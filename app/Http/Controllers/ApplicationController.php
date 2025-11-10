<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Http\Requests\StoreApplicationRequest;
use Illuminate\Support\Facades\Auth;

class ApplicationController extends Controller
{
    public function index()
    {
        if (Auth::user()->role === 'operator') {
            return response()->json(Aplication::with('category', 'user')->get());
        }

        $applications = Application::where('user_id', Auth::id())
            ->with('category')
            ->get();

        return response()->json($applications);
    }

    public function store(StoreApplicationRequest $request)
    {
        $application = Application::create([
            'title' => $request->title,
            'content' => $request->content,
            'category_id' => $request->category_id,
            'user_id' => Auth::id(),
            'status' => 'Создана'
        ]);

        return response()->json($application, 201);
    }

    public function destroy(Application $application)
    {
        $this->authorize('delete', $application);

        $application->delete();
        return response()->json(null, 204);
    }

    public function update(StoreApplicationRequest $request, Application $application)
    {
        if (Auth::user()->role !== 'operator') {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $application->update($request->validated());
        return response()->json($application);
    }
}
