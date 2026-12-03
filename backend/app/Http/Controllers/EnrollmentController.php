<?php

namespace App\Http\Controllers;

use App\Http\Resources\EnrollmentResource;
use App\Models\Enrollment;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Gate;

class EnrollmentController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        return EnrollmentResource::collection(Enrollment::where('user_id', $request->user()->id)
            ->with('programVersion.trainingProgram')->latest()->paginate(12));
    }

    public function show(Enrollment $enrollment): EnrollmentResource
    {
        Gate::authorize('view', $enrollment);

        return new EnrollmentResource($enrollment->load(['programVersion.trainingProgram', 'programVersion.courses.modules.lessons.material', 'progress']));
    }
}
