<?php

namespace App\Http\Controllers;

use App\Jobs\SendGrantScoreAssignedNotification;
use App\Models\GrantForm;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use ZipArchive;

class GrantFormController extends Controller
{
    
    use AuthorizesRequests;

    public function index(Request $request)
    {
        $search = trim((string) $request->string('search'));
        $direction = trim((string) $request->string('direction'));
        $pendingStatuses = ['pending', 'Jarayonda', 'jarayonda'];

        $baseQuery = GrantForm::query()
            ->where(function ($statusQuery) use ($pendingStatuses) {
                $statusQuery->whereNull('reg_status')
                    ->orWhereNull('admin_status')
                    ->orWhereNull('final_status')
                    ->orWhereIn('reg_status', $pendingStatuses)
                    ->orWhereIn('admin_status', $pendingStatuses)
                    ->orWhereIn('final_status', $pendingStatuses);
            });

        $grants = (clone $baseQuery)
            ->select('id', 'fio', 'gpa', 'phone', 'email', 'faculty', 'direction', 'course', 'absences', 'lang', 'group', 'user_id', 'reg_status', 'reg_rejection_reason', 'admin_status', 'admin_rejection_reason', 'final_status', 'final_rejection_reason', 'grant_score', 'grant_type', 'language_certificate', 'activity_file')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('fio', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhere('faculty', 'like', "%{$search}%")
                        ->orWhere('direction', 'like', "%{$search}%");
                });
            })
            ->when($direction !== '', function ($query) use ($direction) {
                $query->where('direction', $direction);
            })
            ->latest()
            ->get()
            ->map(function (GrantForm $grant) {
                return [
                    ...$grant->toArray(),
                    'language_certificate_url' => $grant->language_certificate
                        ? route('grants.file.preview', ['id' => $grant->id, 'type' => 'language_certificate'], true)
                        : null,
                    'activity_file_url' => $grant->activity_file
                        ? route('grants.file.preview', ['id' => $grant->id, 'type' => 'activity_file'], true)
                        : null,
                ];
            });

        $directions = (clone $baseQuery)
            ->whereNotNull('direction')
            ->where('direction', '!=', '')
            ->select('direction')
            ->distinct()
            ->orderBy('direction')
            ->pluck('direction')
            ->values();

        return Inertia::render('Applications/Index', [
            'grants' => $grants,
            'directions' => $directions,
            'filters' => [
                'search' => $search,
                'direction' => $direction,
            ],
        ]);
    }

    public function scoredApplications(Request $request)
    {
        $search = trim((string) $request->string('search'));

        $grants = GrantForm::select(
            'id',
            'fio',
            'phone',
            'email',
            'faculty',
            'direction',
            'course',
            'group',
            'gpa',
            'absences',
            'lang',
            'grant_score',
            'grant_type',
            'reg_status',
            'admin_status',
            'final_status'
        )
            ->where('grant_score', '>', 0)
            ->where('reg_status', 'approved')
            ->where('admin_status', 'approved')
            ->where('final_status', 'approved')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('fio', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhere('faculty', 'like', "%{$search}%")
                        ->orWhere('direction', 'like', "%{$search}%")
                        ->orWhere('course', 'like', "%{$search}%")
                        ->orWhere('group', 'like', "%{$search}%")
                        ->orWhere('lang', 'like', "%{$search}%")
                        ->orWhere('grant_type', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('grant_score')
            ->get()
            ->map(function (GrantForm $grant) {
                $data = $grant->toArray();

                return $data;
            });

        return Inertia::render('Tables/BasicTables', [
            'grants' => $grants,
            'filters' => [
                'search' => $search,
            ],
        ]);
    }

    public function rejectedApplications(Request $request)
    {
        $search = trim((string) $request->string('search'));
        $direction = trim((string) $request->string('direction'));

        $baseQuery = GrantForm::query()
            ->with([
                'registrarReviewer:id,name',
                'adminReviewer:id,name',
            ])
            ->select(
                'id',
                'fio',
                'phone',
                'email',
                'faculty',
                'direction',
                'course',
                'group',
                'gpa',
                'absences',
                'lang',
                'grant_score',
                'grant_type',
                'reg_status',
                'reg_rejection_reason',
                'admin_status',
                'admin_rejection_reason',
                'final_status',
                'final_rejection_reason',
                'reg_reviewed_by',
                'admin_reviewed_by'
            )
            ->where(function ($query): void {
                $query
                    ->where('reg_status', 'rejected')
                    ->orWhere('admin_status', 'rejected')
                    ->orWhere('final_status', 'rejected');
            });

        $grants = (clone $baseQuery)
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('fio', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhere('faculty', 'like', "%{$search}%")
                        ->orWhere('direction', 'like', "%{$search}%")
                        ->orWhere('course', 'like', "%{$search}%")
                        ->orWhere('group', 'like', "%{$search}%")
                        ->orWhereHas('registrarReviewer', function ($reviewerQuery) use ($search) {
                            $reviewerQuery->where('name', 'like', "%{$search}%");
                        })
                        ->orWhereHas('adminReviewer', function ($reviewerQuery) use ($search) {
                            $reviewerQuery->where('name', 'like', "%{$search}%");
                        });
                });
            })
            ->when($direction !== '', function ($query) use ($direction) {
                $query->where('direction', $direction);
            })
            ->latest()
            ->get()
            ->map(function (GrantForm $grant) {
                $rejectedStage = '-';
                $rejectedByName = '-';
                $rejectedByRole = '-';

                if ($grant->reg_status === 'rejected') {
                    $rejectedStage = 'Registrator';
                    $rejectedByName = $grant->registrarReviewer?->name ?? '-';
                    $rejectedByRole = 'registrator';
                } elseif ($grant->admin_status === 'rejected') {
                    $rejectedStage = 'Admin';
                    $rejectedByName = $grant->adminReviewer?->name ?? '-';
                    $rejectedByRole = 'admin';
                } elseif ($grant->final_status === 'rejected') {
                    $rejectedStage = 'Yakuniy';
                }

                return [
                    ...$grant->toArray(),
                    'registrar_reviewer_name' => $grant->registrarReviewer?->name ?? '-',
                    'admin_reviewer_name' => $grant->adminReviewer?->name ?? '-',
                    'reg_rejection_reason' => $grant->reg_rejection_reason ?? '-',
                    'admin_rejection_reason' => $grant->admin_rejection_reason ?? '-',
                    'final_rejection_reason' => $grant->final_rejection_reason ?? '-',
                    'rejected_stage' => $rejectedStage,
                    'rejected_by_name' => $rejectedByName,
                    'rejected_by_role' => $rejectedByRole,
                ];
            });

        $directions = (clone $baseQuery)
            ->whereNotNull('direction')
            ->where('direction', '!=', '')
            ->select('direction')
            ->distinct()
            ->orderBy('direction')
            ->pluck('direction')
            ->values();

        return Inertia::render('Applications/Rejected', [
            'grants' => $grants,
            'directions' => $directions,
            'filters' => [
                'search' => $search,
                'direction' => $direction,
            ],
        ]);
    }

    /**
     * Yangi resurs uchun forma ko\'rsatish.
     */
    public function create()
    {
        //
    }

    /**
     * Yangi yaratilgan resursni saqlash.
     */
    public function store(Request $request)
    {

        $data = $request->validate([
            'fio' => 'required|string',
            'gpa' => 'required|numeric|min:0|max:5',
            'phone' => 'required|string',
            'email' => 'required|email',
            'faculty' => 'required|string',
            'direction' => 'required|string|max:250',
            'course' => 'required|string',
            'absences' => 'required|integer|min:0',
            'lang' => 'required',
            'group' => 'required|string',
            'reg_status' => 'nullable|string',
            'admin_status' => 'nullable|string',
            'grant_score' => 'nullable|numeric|min:0|max:100',
            'language_certificate' => 'nullable|file|mimes:pdf|max:5120',
            'activity_file' => 'nullable|file|mimes:docx|max:10240',
        ]);

        if ($request->hasFile('language_certificate')) {
            $data['language_certificate'] = $request->file('language_certificate')
                ->store('grants/pdf', 'public');
        }

        if ($request->hasFile('activity_file')) {
            $data['activity_file'] = $request->file('activity_file')
                ->store('grants/word', 'public');
        }
        $data['user_id'] = Auth::id();
        GrantForm::create($data);

        return redirect()->route('results')->with('success', 'Ariza muvaffaqiyatli yuborildi');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Belgilangan resursni tahrirlash formasini ko\'rsatish.
     */
    public function edit(string $id)
    {
        //
    }

    public function update(Request $request, string $id)
    {
        $application = GrantForm::findOrFail($id);

        $this->authorize('update', $application);

        $data = $request->validate([
            'fio' => 'required|string',
            'gpa' => 'required|numeric|min:0|max:5',
            'phone' => 'required|string',
            'email' => 'required|email',
            'faculty' => 'required|string|max:250',
            'direction' => 'required|string|max:250',
            'course' => 'required|string',
            'absences' => 'required|integer|min:0',
            'lang' => 'required|string',
            'group' => 'required|string',
            'language_certificate' => 'nullable|file|mimes:pdf|max:5120',
            'activity_file' => 'nullable|file|mimes:docx|max:10240',
        ]);

        if ($request->hasFile('language_certificate')) {
            $data['language_certificate'] = $request->file('language_certificate')
                ->store('grants/pdf', 'public');
        }

        if ($request->hasFile('activity_file')) {
            $data['activity_file'] = $request->file('activity_file')
                ->store('grants/word', 'public');
        }

        $application->update($data);

        return redirect()->route('results')->with('success', 'Ariza yangilandi');
    }

    public function destroy(string $id)
    {
        $grantForm = GrantForm::findOrFail($id);

        $this->authorize('delete', $grantForm);

        $grantForm->delete();

        return redirect()->back()->with('success', 'Ariza o‘chirildi');
    }

    public function updateRegistrar(Request $request, $id)
    {
        $grant = GrantForm::findOrFail($id);
        $authUser = Auth::user();

        $data = $request->validate([
            'gpa' => 'nullable|numeric|min:0|max:5',
            'absences' => 'nullable|integer|min:0',
            'reg_status' => 'nullable|string',
            'reg_rejection_reason' => [
                'nullable',
                'string',
                'max:1000',
                Rule::requiredIf(fn () => $request->input('reg_status') === 'rejected'),
            ],
        ]);

        if ($request->input('reg_status') !== 'rejected') {
            $data['reg_rejection_reason'] = null;
        }

        if ($authUser && $authUser->role === 'registrator') {
            $data['reg_reviewed_by'] = $authUser->id;
        }

        $grant->update($data);

        return back()->with('success', 'Registrar updated');
    }

    public function updateAdmin(Request $request, $id)
    {
        $grant = GrantForm::findOrFail($id);
        $authUser = Auth::user();

        $data = $request->validate([
            'lang' => 'nullable|string',
            'admin_status' => 'nullable|string',
            'admin_rejection_reason' => [
                'nullable',
                'string',
                'max:1000',
                Rule::requiredIf(fn () => $request->input('admin_status') === 'rejected'),
            ],
        ]);

        if ($request->input('admin_status') !== 'rejected') {
            $data['admin_rejection_reason'] = null;
        }

        if ($authUser && $authUser->role === 'admin') {
            $data['admin_reviewed_by'] = $authUser->id;
        }

        $grant->update($data);

        return redirect()->route('grant-application.index')->with('success', 'Admin updated');
    }

    public function updateDean(Request $request, $id)
    {
        $grant = GrantForm::findOrFail($id);
        $previousGrantScore = $grant->grant_score;

        $data = $request->validate([
            'final_status' => ['nullable', 'string'],
            'final_rejection_reason' => [
                'nullable',
                'string',
                'max:1000',
                Rule::requiredIf(fn () => $request->input('final_status') === 'rejected'),
            ],
            'grant_score' => [
                Rule::requiredIf(fn () => $request->input('final_status') !== 'rejected'),
                'nullable',
                'numeric',
                Rule::when(
                    $request->input('final_status') === 'rejected',
                    ['min:0'],
                    ['gt:0']
                ),
                'max:100',
            ],
        ]);

        if ($request->input('final_status') !== 'rejected') {
            $data['final_rejection_reason'] = null;
        }

        $grant->update($data);

        if (
            array_key_exists('grant_score', $data)
            && $data['grant_score'] !== null
            && (float) $data['grant_score'] !== (float) $previousGrantScore
        ) {
            SendGrantScoreAssignedNotification::dispatch($grant->id);
        }

        return back()->with('success', 'Dean updated');
    }

    public function saveRanges(Request $request)
    {
     

        $validated = $request->validate([
            'ranges' => 'required|array',
            'ranges.*.type' => 'required|string',
            'ranges.*.min' => 'required|numeric|min:0|max:100',
            'ranges.*.max' => 'required|numeric|min:0|max:100',
        ]);


        $ranges = collect($validated['ranges'])->map(function ($range, $index) {

            $min = (float) $range['min'];
            $max = (float) $range['max'];

            Log::info("RANGE #$index BEFORE SWAP", [
                'type' => $range['type'],
                'min' => $min,
                'max' => $max,
            ]);

            // swap
            if ($min > $max) {
                Log::warning('SWAP DETECTED', [
                    'type' => $range['type'],
                    'min' => $min,
                    'max' => $max,
                ]);

                [$min, $max] = [$max, $min];
            }

            $clean = [
                'type' => $range['type'],
                'min' => $min,
                'max' => $max,
            ];


            return $clean;
        })->toArray();

      

       

        for ($i = 0; $i < count($ranges); $i++) {
            for ($j = $i + 1; $j < count($ranges); $j++) {

                Log::info("CHECK $i vs $j", [
                    'A' => $ranges[$i],
                    'B' => $ranges[$j],
                ]);

                if (
                    $ranges[$i]['min'] <= $ranges[$j]['max'] &&
                    $ranges[$i]['max'] >= $ranges[$j]['min']
                ) {
                    Log::error('OVERLAP FOUND', [
                        'A' => $ranges[$i],
                        'B' => $ranges[$j],
                    ]);

                    return back()->withErrors([
                        'msg' => 'Range overlap bor!',
                    ]);
                }
            }
        }

        session(['grant_ranges' => $ranges]);

      

        return back()->with('success', 'Ranges saqlandi');
    }

    public function assignGrants()
    {


        $ranges = session('grant_ranges');

       

        if (! $ranges || count($ranges) === 0) {
            Log::error('NO RANGES FOUND IN SESSION');

            return back()->withErrors(['msg' => 'Ranges topilmadi']);
        }

        usort($ranges, function ($a, $b) {
            return $b['min'] <=> $a['min'];
        });

        Log::info('SORTED RANGES:', $ranges);

        $students = GrantForm::whereNotNull('grant_score')->get();

        Log::info('TOTAL STUDENTS:', ['count' => $students->count()]);

        foreach ($students as $student) {

            $score = (float) $student->grant_score;

            Log::info('STUDENT CHECK START', [
                'id' => $student->id,
                'score' => $score,
            ]);

            $assigned = false;

            foreach ($ranges as $range) {

                $min = (float) $range['min'];
                $max = (float) $range['max'];

                Log::info('CHECK RANGE', [
                    'student_id' => $student->id,
                    'range' => $range,
                    'score' => $score,
                ]);

                if ($score >= $min && $score <= $max) {

                    Log::info('MATCH FOUND', [
                        'student_id' => $student->id,
                        'type' => $range['type'],
                    ]);

                    $student->update([
                        'grant_type' => $range['type'],
                        'min_score' => $min,
                        'max_score' => $max,
                    ]);

                    $assigned = true;
                    break;
                }
            }

            if (! $assigned) {

                Log::warning('NO MATCH', [
                    'student_id' => $student->id,
                    'score' => $score,
                ]);

                $student->update([
                    'grant_type' => '0%',
                    'min_score' => 0,
                    'max_score' => 0,
                ]);
            }
        }

        Log::info('================ ASSIGN END ================');

        return back()->with('success', 'Grantlar taqsimlandi');
    }

    public function viewFile(Request $request, int $id, string $type)
    {
        $fieldMap = [
            'language_certificate' => 'language_certificate',
            'activity_file' => 'activity_file',
        ];

        if (! array_key_exists($type, $fieldMap)) {
            abort(404);
        }

        $grant = GrantForm::query()->findOrFail($id);
        $path = $grant->{$fieldMap[$type]};

        if (! $path || ! Storage::disk('public')->exists($path)) {
            abort(404);
        }

        $absolutePath = Storage::disk('public')->path($path);
        $mimeType = Storage::disk('public')->mimeType($path) ?: 'application/octet-stream';
        $extension = strtolower(pathinfo($absolutePath, PATHINFO_EXTENSION));
        $previewMode = $request->boolean('preview');

        if ($previewMode && $type === 'activity_file') {
            if ($extension === 'docx') {
                $docxHtml = $this->parseDocxToHtml($absolutePath);

                return response($docxHtml, 200, [
                    'Content-Type' => 'text/html; charset=UTF-8',
                ]);
            }

            if ($extension === 'doc') {
                return response(
                    '<div style="padding:24px;font-family:Arial,sans-serif;">DOC format qo\'llab-quvvatlanmaydi. Faylni DOCX ga o\'tkazib qayta yuklang.</div>',
                    200,
                    ['Content-Type' => 'text/html; charset=UTF-8']
                );
            }
        }

        return response()->file($absolutePath, [
            'Content-Type' => $mimeType,
            'Content-Disposition' => 'inline; filename="'.basename($path).'"',
        ]);
    }

    private function parseDocxToHtml(string $absolutePath): string
    {
        $zip = new ZipArchive;

        if ($zip->open($absolutePath) !== true) {
            return '<div style="padding:24px;font-family:Arial,sans-serif;">DOCX fayl ochilmadi.</div>';
        }

        $xml = $zip->getFromName('word/document.xml');
        $relationsXml = $zip->getFromName('word/_rels/document.xml.rels');

        if (! $xml) {
            $zip->close();

            return '<div style="padding:24px;font-family:Arial,sans-serif;">DOCX tarkibi topilmadi.</div>';
        }

        $imageTargetsByRelationId = [];

        if ($relationsXml) {
            $relationsDocument = new \DOMDocument;

            if (@$relationsDocument->loadXML($relationsXml)) {
                $relationsXpath = new \DOMXPath($relationsDocument);
                $relationsXpath->registerNamespace('rel', 'http://schemas.openxmlformats.org/package/2006/relationships');

                foreach ($relationsXpath->query('//rel:Relationship') ?: [] as $relationshipNode) {
                    /** @var \DOMElement $relationshipNode */
                    $relationshipType = (string) $relationshipNode->getAttribute('Type');

                    if (! str_contains($relationshipType, '/image')) {
                        continue;
                    }

                    $relationId = (string) $relationshipNode->getAttribute('Id');
                    $target = (string) $relationshipNode->getAttribute('Target');

                    if ($relationId !== '' && $target !== '') {
                        $imageTargetsByRelationId[$relationId] = $target;
                    }
                }
            }
        }

        $document = new \DOMDocument;

        if (! @$document->loadXML($xml)) {
            $zip->close();

            return '<div style="padding:24px;font-family:Arial,sans-serif;">DOCX tarkibini o\'qib bo\'lmadi.</div>';
        }

        $xpath = new \DOMXPath($document);
        $xpath->registerNamespace('w', 'http://schemas.openxmlformats.org/wordprocessingml/2006/main');
        $xpath->registerNamespace('a', 'http://schemas.openxmlformats.org/drawingml/2006/main');
        $xpath->registerNamespace('r', 'http://schemas.openxmlformats.org/officeDocument/2006/relationships');

        $paragraphHtml = [];
        $paragraphNodes = $xpath->query('//w:body/w:p');

        foreach ($paragraphNodes ?: [] as $paragraphNode) {
            $textParts = [];

            foreach ($xpath->query('.//w:t', $paragraphNode) ?: [] as $textNode) {
                $textParts[] = $textNode->textContent;
            }

            $paragraphText = trim(implode('', $textParts));
            $innerBlockHtml = '';

            if ($paragraphText !== '') {
                $innerBlockHtml .= '<p style="margin:0 0 12px;">'.e($paragraphText).'</p>';
            }

            foreach ($xpath->query('.//a:blip', $paragraphNode) ?: [] as $blipNode) {
                /** @var \DOMElement $blipNode */
                $relationId = (string) $blipNode->getAttributeNS(
                    'http://schemas.openxmlformats.org/officeDocument/2006/relationships',
                    'embed'
                );

                if ($relationId === '' || ! isset($imageTargetsByRelationId[$relationId])) {
                    continue;
                }

                $internalImagePath = $this->resolveDocxMediaPath($imageTargetsByRelationId[$relationId]);
                $imageContent = $zip->getFromName($internalImagePath);

                if ($imageContent === false) {
                    continue;
                }

                $mimeType = $this->guessMimeTypeFromExtension($internalImagePath);
                $base64Image = base64_encode($imageContent);

                $innerBlockHtml .= '<div style="margin:0 0 12px;">'
                    .'<img src="data:'.$mimeType.';base64,'.$base64Image.'" alt="DOCX image" style="max-width:100%;height:auto;border-radius:6px;" />'
                    .'</div>';
            }

            if ($innerBlockHtml !== '') {
                $paragraphHtml[] = $innerBlockHtml;
            }
        }

        $zip->close();

        if ($paragraphHtml === []) {
            return '<div style="padding:24px;font-family:Arial,sans-serif;">Faylda ko\'rsatish uchun matn yoki rasm topilmadi.</div>';
        }

        return '<div style="padding:24px;font-family:Arial,sans-serif;line-height:1.6;">'.implode('', $paragraphHtml).'</div>';
    }

    private function resolveDocxMediaPath(string $target): string
    {
        $normalizedTarget = str_replace('\\', '/', $target);
        $normalizedTarget = preg_replace('#^\.\./#', '', $normalizedTarget ?? '') ?? '';

        if (str_starts_with($normalizedTarget, '/')) {
            $normalizedTarget = ltrim($normalizedTarget, '/');
        }

        if (! str_starts_with($normalizedTarget, 'word/')) {
            $normalizedTarget = 'word/'.$normalizedTarget;
        }

        return $normalizedTarget;
    }

    private function guessMimeTypeFromExtension(string $path): string
    {
        $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));

        return match ($extension) {
            'jpg', 'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'gif' => 'image/gif',
            'webp' => 'image/webp',
            'bmp' => 'image/bmp',
            'svg' => 'image/svg+xml',
            default => 'application/octet-stream',
        };
    }
}
