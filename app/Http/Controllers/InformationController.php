<?php

namespace App\Http\Controllers;

use App\Models\Direction;
use App\Models\Faculty;
use App\Models\Group;
use App\Models\Information;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class InformationController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Information/Index', [
            'informationItems' => Information::query()->latest()->get(),
            'faculties' => Faculty::query()->with('directions')->latest()->get(),
            'directions' => Direction::query()->with('faculty:id,name')->latest()->get(),
            'groups' => Group::query()
                ->with(['faculty:id,name', 'direction:id,name'])
                ->latest()
                ->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'application_start_date' => ['required', 'date'],
            'application_end_date' => ['required', 'date', 'after_or_equal:application_start_date'],
            'allocated_amount' => ['nullable', 'numeric', 'min:0'],
            'grant_winners_count' => ['nullable', 'integer', 'min:0'],
            'faculty_information' => ['nullable', 'string', 'max:2000'],
        ]);

        Information::query()->create($validated);

        return back()->with('success', 'Ma\'lumot yaratildi.');
    }

    public function update(Request $request, Information $information)
    {
        $validated = $request->validate([
            'application_start_date' => ['required', 'date'],
            'application_end_date' => ['required', 'date', 'after_or_equal:application_start_date'],
            'allocated_amount' => ['nullable', 'numeric', 'min:0'],
            'grant_winners_count' => ['nullable', 'integer', 'min:0'],
            'faculty_information' => ['nullable', 'string', 'max:2000'],
        ]);

        $information->update($validated);

        return back()->with('success', 'Ma\'lumot yangilandi.');
    }

    public function destroy(Information $information)
    {
        $information->delete();

        return back()->with('success', 'Ma\'lumot o\'chirildi.');
    }

    public function storeFaculty(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'dean_full_name' => ['required', 'string', 'max:255'],
        ]);

        Faculty::query()->create($validated);

        return back()->with('success', 'Fakultet qo\'shildi.');
    }

    public function updateFaculty(Request $request, Faculty $faculty)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'dean_full_name' => ['required', 'string', 'max:255'],
        ]);

        $faculty->update($validated);

        return back()->with('success', 'Fakultet yangilandi.');
    }

    public function destroyFaculty(Faculty $faculty)
    {
        $faculty->delete();

        return back()->with('success', 'Fakultet o\'chirildi.');
    }

    public function storeDirection(Request $request)
    {
        $validated = $request->validate([
            'faculty_id' => ['required', 'integer', 'exists:faculties,id'],
            'name' => ['required', 'string', 'max:255'],
            'deputy_dean_full_name' => ['required', 'string', 'max:255'],
        ]);

        Direction::query()->create($validated);

        return back()->with('success', 'Yo\'nalish qo\'shildi.');
    }

    public function updateDirection(Request $request, Direction $direction)
    {
        $validated = $request->validate([
            'faculty_id' => ['required', 'integer', 'exists:faculties,id'],
            'name' => ['required', 'string', 'max:255'],
            'deputy_dean_full_name' => ['required', 'string', 'max:255'],
        ]);

        $direction->update($validated);

        return back()->with('success', 'Yo\'nalish yangilandi.');
    }

    public function destroyDirection(Direction $direction)
    {
        $direction->delete();

        return back()->with('success', 'Yo\'nalish o\'chirildi.');
    }

    public function storeGroup(Request $request)
    {
        $validated = $request->validate([
            'faculty_id' => ['required', 'integer', 'exists:faculties,id'],
            'direction_id' => [
                'required',
                'integer',
                Rule::exists('directions', 'id')->where(function ($query) use ($request) {
                    $query->where('faculty_id', $request->input('faculty_id'));
                }),
            ],
            'name' => ['required', 'string', 'max:255'],
        ]);

        Group::query()->create($validated);

        return back()->with('success', 'Guruh qo\'shildi.');
    }

    public function updateGroup(Request $request, Group $group)
    {
        $validated = $request->validate([
            'faculty_id' => ['required', 'integer', 'exists:faculties,id'],
            'direction_id' => [
                'required',
                'integer',
                Rule::exists('directions', 'id')->where(function ($query) use ($request) {
                    $query->where('faculty_id', $request->input('faculty_id'));
                }),
            ],
            'name' => ['required', 'string', 'max:255'],
        ]);

        $group->update($validated);

        return back()->with('success', 'Guruh yangilandi.');
    }

    public function destroyGroup(Group $group)
    {
        $group->delete();

        return back()->with('success', 'Guruh o\'chirildi.');
    }
}
