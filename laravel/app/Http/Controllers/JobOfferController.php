<?php

namespace App\Http\Controllers;

use App\Models\JobOffer;
use Illuminate\Http\Request;

class JobOfferController extends Controller
{
    // GET (Всі вакансії)
    public function index()
    {
        return response()->json(JobOffer::all(), 200);
    }

    // POST (Створення)
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'company' => 'required|string',
        ]);

        $job = JobOffer::create($validated);
        return response()->json($job, 201);
    }

    // GET (Один запис)
    public function show($id)
    {
        $job = JobOffer::find($id);
        
        if (!$job) {
            return response()->json(['error' => 'Vacancy not found in database'], 404);
        }
        
        return response()->json($job, 200);
    }

    // PATCH (Оновлення)
    public function update(Request $request, $id)
    {
        $job = JobOffer::find($id);
        
        if (!$job) {
            return response()->json(['error' => 'Vacancy not found for update'], 404);
        }

        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'description' => 'sometimes|string',
            'company' => 'sometimes|string',
        ]);

        $job->update($validated);
        return response()->json($job, 200);
    }

    // DELETE (Видалення)
    public function destroy($id)
    {
        $job = JobOffer::find($id);
        
        if (!$job) {
            return response()->json(['error' => 'Vacancy already deleted or does not exist'], 404);
        }

        $job->delete();
        return response()->json(null, 204);
    }
}