<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::where(
            'user_id',
            $request->user()->id
        )
            ->withCount(['transactions', 'budgets'])
            ->orderBy('name')
            ->get();

        $incomeCategories = $categories->where('type', 'income');

        $expenseCategories = $categories->where('type', 'expense');

        return view('categories.index', compact(
            'incomeCategories',
            'expenseCategories'
        ));
    }

    public function store(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'type' => [
                'required',
                Rule::in(['income', 'expense']),
            ],

            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('categories', 'name')
                    ->where('user_id', $user->id)
                    ->where('type', $request->input('type')),
            ],
        ]);

        $category = new Category();

        $category->user_id = $user->id;
        $category->name = $validated['name'];
        $category->type = $validated['type'];

        $category->save();

        return redirect()
            ->route('categories.index')
            ->with('success', 'Category added successfully.');
    }

    public function update(Request $request, Category $category)
    {
        $user = $request->user();

        abort_unless(
            (int) $category->user_id === (int) $user->id,
            403
        );

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('categories', 'name')
                    ->where('user_id', $user->id)
                    ->where('type', $category->type)
                    ->ignore($category->id),
            ],
        ]);

        $category->name = $validated['name'];

        $category->save();

        return redirect()
            ->route('categories.index')
            ->with('success', 'Category updated successfully.');
    }

    public function destroy(Request $request, Category $category)
    {
        abort_unless(
            (int) $category->user_id === (int) $request->user()->id,
            403
        );

        if ($category->transactions()->exists()) {
            return redirect()
                ->route('categories.index')
                ->with(
                    'error',
                    'This category cannot be deleted because it contains transactions.'
                );
        }

        if ($category->budgets()->exists()) {
            return redirect()
                ->route('categories.index')
                ->with(
                    'error',
                    'This category cannot be deleted because it is used by a budget.'
                );
        }

        try {
            $category->delete();
        } catch (QueryException $exception) {
            if ((int) ($exception->errorInfo[1] ?? 0) !== 1451) {
                throw $exception;
            }

            return redirect()
                ->route('categories.index')
                ->with(
                    'error',
                    'This category cannot be deleted because it is still in use.'
                );
        }

        return redirect()
            ->route('categories.index')
            ->with('success', 'Category deleted successfully.');
    }
}
