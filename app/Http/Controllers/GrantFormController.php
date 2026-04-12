<?php

namespace App\Http\Controllers;

use App\Models\GrantForm;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class GrantFormController extends Controller
{
    use AuthorizesRequests;

    public function index()
    {
        $grants = GrantForm::select('id', 'fio', 'gpa', 'phone', 'email', 'faculty', 'direction', 'course', 'absences', 'lang', 'group', 'user_id', 'reg_status', 'admin_status', 'dean_status', 'grant_score', 'grant_type')->latest()->get();

        return Inertia::render('Applications/Index', [
            'grants' => $grants,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $data = $request->validate([
            'fio' => 'required|string|max:100',
            'gpa' => 'required|numeric',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|max:150',
            'faculty' => 'required|string|max:50',
            'direction' => 'required|string|max:250',
            'course' => 'required|string|max:50',
            'absences' => 'required|numeric',
            'lang' => 'required',
            'group' => 'required|string|max:50',
            'reg_status' => 'nullable|string|max:50',
            'admin_status' => 'nullable|string|max:50',
            'grant_score' => 'nullable|string|max:50',
            'language_certificate' => 'nullable|file|mimes:pdf|max:5120',
            'activity_file' => 'nullable|file|mimes:zip|max:10240',
            'reg_status' => 'nullable|string|max:50',
            'admin_status' => 'nullable|string|max:50',
            'grant_score' => 'nullable|string|max:50',
        ]);

        if ($request->hasFile('language_certificate')) {
            $data['language_certificate'] = $request->file('language_certificate')
                ->store('grants/pdf', 'public');
        }


        if ($request->hasFile('activity_file')) {
            $data['activity_file'] = $request->file('activity_file')
                ->store('grants/zip', 'public');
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
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    public function update(Request $request, string $id)
    {
        dd($request->all());
        $application = GrantForm::findOrFail($id);

        $this->authorize('update', $application);

        $data = $request->validate([
            'fio' => 'required|string|max:100',
            'gpa' => 'required|numeric',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|max:150',
            'faculty' => 'required|string|max:50',
            'direction' => 'required|string|max:250',
            'course' => 'required|string|max:50',
            'absences' => 'required|numeric',
            'lang' => 'required',
            'group' => 'required|string|max:50',
        ]);

        $application->update($data);

        return redirect()->route('results', $application->id);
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

        $data = $request->validate([
            'gpa' => 'nullable|numeric',
            'absences' => 'nullable|numeric',
            'reg_status' => 'nullable|string',
        ]);

        $grant->update($data);

        return back()->with('success', 'Registrar updated');
    }

    public function updateAdmin(Request $request, $id)
    {
        $grant = GrantForm::findOrFail($id);

        $data = $request->validate([
            'lang' => 'nullable|string',
            'admin_status' => 'nullable|string',
        ]);

        $grant->update($data);

        return redirect()->route('grant-application.index')->with('success', 'Admin updated');
    }

    public function updateDean(Request $request, $id)
    {
        $grant = GrantForm::findOrFail($id);

        $data = $request->validate([
            'grant_score' => 'nullable|string',
            'dean_status' => 'nullable|string',
        ]);

        $grant->update($data);

        return back()->with('success', 'Dean updated');
    }

    public function saveRanges(Request $request)
{
    Log::info('================ SAVE RANGES START ================');
    Log::info('RAW REQUEST:', $request->all());

    $validated = $request->validate([
        'ranges' => 'required|array',
        'ranges.*.type' => 'required|string',
        'ranges.*.min' => 'required|numeric|min:0|max:100',
        'ranges.*.max' => 'required|numeric|min:0|max:100',
    ]);

    Log::info('VALIDATED DATA:', $validated);

    $ranges = collect($validated['ranges'])->map(function ($range, $index) {

        $min = (float) $range['min'];
        $max = (float) $range['max'];

        Log::info("RANGE #$index BEFORE SWAP", [
            'type' => $range['type'],
            'min' => $min,
            'max' => $max
        ]);

        // swap
        if ($min > $max) {
            Log::warning("SWAP DETECTED", [
                'type' => $range['type'],
                'min' => $min,
                'max' => $max
            ]);

            [$min, $max] = [$max, $min];
        }

        $clean = [
            'type' => $range['type'],
            'min' => $min,
            'max' => $max,
        ];

        Log::info("RANGE #$index AFTER CLEAN", $clean);

        return $clean;
    })->toArray();

    Log::info('FINAL RANGES:', $ranges);

    // overlap check
    Log::info('OVERLAP CHECK START');

    for ($i = 0; $i < count($ranges); $i++) {
        for ($j = $i + 1; $j < count($ranges); $j++) {

            Log::info("CHECK $i vs $j", [
                'A' => $ranges[$i],
                'B' => $ranges[$j]
            ]);

            if (
                $ranges[$i]['min'] <= $ranges[$j]['max'] &&
                $ranges[$i]['max'] >= $ranges[$j]['min']
            ) {
                Log::error('OVERLAP FOUND', [
                    'A' => $ranges[$i],
                    'B' => $ranges[$j]
                ]);

                return back()->withErrors([
                    'msg' => 'Range overlap bor!'
                ]);
            }
        }
    }

    session(['grant_ranges' => $ranges]);

    Log::info('SESSION SAVED SUCCESSFULLY', $ranges);
    Log::info('================ SAVE RANGES END ================');

    return back()->with('success', 'Ranges saqlandi');
}

public function assignGrants()
{
   
    Log::info('================ ASSIGN START ================');

    $ranges = session('grant_ranges');

    Log::info('SESSION RANGES:', $ranges ?? []);

    if (!$ranges || count($ranges) === 0) {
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

        Log::info("STUDENT CHECK START", [
            'id' => $student->id,
            'score' => $score
        ]);

        $assigned = false;

        foreach ($ranges as $range) {

            $min = (float) $range['min'];
            $max = (float) $range['max'];

            Log::info("CHECK RANGE", [
                'student_id' => $student->id,
                'range' => $range,
                'score' => $score
            ]);

            if ($score >= $min && $score <= $max) {

                Log::info("MATCH FOUND", [
                    'student_id' => $student->id,
                    'type' => $range['type']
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

        if (!$assigned) {

            Log::warning("NO MATCH", [
                'student_id' => $student->id,
                'score' => $score
            ]);

            $student->update([
                'grant_type' => '0%',
                'min_score' => null,
                'max_score' => null,
            ]);
        }
    }

    Log::info('================ ASSIGN END ================');

    return back()->with('success', 'Grantlar taqsimlandi');
}
}
