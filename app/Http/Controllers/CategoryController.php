<?php

/**
 * Author: Leon Wasiliew
 * Date: 2025-12-13
 * INET2005
 */


/**
 * Resource: https://www.laraveldocs.com/laravel-12-crud-application-example-step-by-step-tutorial-for-beginners
 */

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    // C (Create) - Shows form to add a new category

    public function create() {
        return view('categories.create');
    }

    // C (Create) - Saves a new category

    public function store(Request $request) {
        // Validates the submitted data (name is required and unique)
        $request->validate([
            'name' => 'required|unique:categories,name', 
        ]);

        // Creates a new category
        Category::create([
            'name' => $request->name
        ]);

        // Redirects to category list with a success message
        return redirect('/categories')->with('success', 'New category was added successfully');
    }


    // R (Read) - Displays all categories

    public function index() {
        // Retrieves all categories from the database
        $allCategories = Category::all();

        // Passes categories to the index view
        return view('categories.index', ['categories' => $allCategories]);
    }

    // U (Update) - Shows form to edit an existing category

    public function edit($categoryId) {
        // Finds the category by ID or shows error if not
        $categoryToBeEdited = Category::findOrFail($categoryId);

        // Passes category to edit view
        return view('categories.edit', ['category' => $categoryToBeEdited]);
    }

    // U (Update) - Saves changes to an existing category

    public function update(Request $request, $categoryId) {
        // Validates the submitted data
        $request->validate([
            // Validates the submitted data (name is required and unique)
            'name' => 'required|unique:categories,name,' . $categoryId, // Ignores the current category
        ]);

        // Finds the category and updates it
        $categoryToBeUpdated = Category::findOrFail($categoryId);
        $categoryToBeUpdated->update([
            'name' => $request->name
        ]);

        // Redirects to category list with a success message
        return redirect('/categories')->with('success', 'Existing category was updated successfully');
    }

    /** TODO: D (Delete) - Deletes a category */
}
