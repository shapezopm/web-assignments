<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Recipe;
use App\Models\Ingredient;
use App\Models\Category;
use App\Models\User;

class WayController extends Controller
{
    public function index()
    {
        $recipes = Recipe::all();
        return view('recipes.index', compact('recipes'));
    }

    public function create()
    {
        $categories = Category::all();
        $ingredients = Ingredient::all();

        return view('recipes.create', compact('categories', 'ingredients'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'cooking_time' => 'required|integer|min:1',
            'category_id' => 'required|exists:categories,id',
            'ingredients' => 'required|array',
            'ingredients.*' => 'exists:ingredients,id',
            'image' => 'nullable|image|max:2048',
        ]);

        $path = null;

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('recipes', 'public');
        }

        $user = User::firstOrFail();

        $recipe = Recipe::create([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'category_id' => $validated['category_id'],
            'cooking_time' => $validated['cooking_time'],
            'user_id' => $user->id,
            'image_path' => $path,
        ]);

        $recipe->ingredients()->attach($validated['ingredients']);

        return redirect()->route('index')
            ->with('success', 'Купаж успешно создан!');
    }

    public function show($id)
    {
        $recipe = Recipe::findOrFail($id);

        return view('recipes.show', compact('recipe'));
    }

    // Форма редактирования
    public function edit($id)
    {
        $recipe = Recipe::findOrFail($id);
        $categories = Category::all();
        $ingredients = Ingredient::all();

        return view('recipes.edit', compact(
            'recipe',
            'categories',
            'ingredients'
        ));
    }

    // Сохранение изменений
    public function update(Request $request, $id)
    {
        $recipe = Recipe::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'cooking_time' => 'required|integer|min:1',
            'category_id' => 'required|exists:categories,id',
            'ingredients' => 'required|array',
            'ingredients.*' => 'exists:ingredients,id',
            'image' => 'nullable|image|max:2048',
        ]);

        $oldImage = $recipe->image_path;

        if ($request->hasFile('image')) {
            $validated['image_path'] = $request->file('image')
                ->store('recipes', 'public');
        }

        $recipe->update([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'cooking_time' => $validated['cooking_time'],
            'category_id' => $validated['category_id'],
            'image_path' => $validated['image_path'] ?? $oldImage,
        ]);

        // Синхронизируем ингредиенты: старые связи заменяются новыми
        $recipe->ingredients()->sync($validated['ingredients']);

        // Удаляем старую фотографию, если загрузили новую
        if (isset($validated['image_path']) && $oldImage) {
            Storage::disk('public')->delete($oldImage);
        }

        return redirect()->route('recipes.show', $recipe->id)
            ->with('success', 'Купаж успешно обновлён!');
    }

    // Удаление рецепта
    public function destroy($id)
    {
        $recipe = Recipe::findOrFail($id);

        if ($recipe->image_path) {
            Storage::disk('public')->delete($recipe->image_path);
        }

        $recipe->delete();

        return redirect()->route('index')
            ->with('success', 'Купаж успешно удалён!');
    }
}