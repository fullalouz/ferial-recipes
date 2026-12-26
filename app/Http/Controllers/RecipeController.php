<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RecipeController extends Controller
{
    private function recipes(): array
    {
        return [
            [
                'id' => 1,
                'name' => 'مقلوبة',
                'category' => 'غداء',
                'time' => 90,
                'price' => 45,
                'description' => 'أرز بالدجاج والخضار المقلية، بينقلب عالتقديم.',
                'ingredients' => 'أرز، دجاج، باذنجان، بطاطا، بهارات',
                'steps' => 'نسلق الدجاج، نقلي الخضار، نرص الطبقات ونطبخهم مع بعض.',
            ],
            [
                'id' => 2,
                'name' => 'مسخن',
                'category' => 'غداء',
                'time' => 75,
                'price' => 55,
                'description' => 'دجاج وبصل مكرمل بزيت الزيتون والسماق على خبز الطابون.',
                'ingredients' => 'دجاج، بصل، سماق، زيت زيتون، خبز طابون',
                'steps' => 'نكرمل البصل بزيت الزيتون، نرش السماق، ونوزعه على الخبز مع الدجاج ونحمّس بالفرن.',
            ],
            [
                'id' => 3,
                'name' => 'مناقيش زعتر',
                'category' => 'فطور',
                'time' => 30,
                'price' => 20,
                'description' => 'عجينة طرية عليها زعتر بزيت الزيتون، فطور بيتي سريع.',
                'ingredients' => 'طحين، خميرة، زعتر، زيت زيتون',
                'steps' => 'نعجن ونترك العجينة ترتاح، نفردها وندهنها بالزعتر ونخبزها.',
            ],
            [
                'id' => 4,
                'name' => 'مهلبية',
                'category' => 'حلويات',
                'time' => 25,
                'price' => 15,
                'description' => 'حليب سميك على نار هادية مع ماء الزهر والمكسرات.',
                'ingredients' => 'حليب، نشا، سكر، ماء زهر، فستق',
                'steps' => 'نخلط الحليب مع النشا والسكر على نار هادية ليثخن، نسكب ونزين.',
            ],
            [
                'id' => 5,
                'name' => 'كنافة نابلسية',
                'category' => 'حلويات',
                'time' => 60,
                'price' => 60,
                'description' => 'كنافة بجبنة عكاوي والقطر، أكلة نابلسية أصيلة.',
                'ingredients' => 'عجينة كنافة، جبنة عكاوي، سمن، قطر، فستق',
                'steps' => 'نفرك العجينة بالسمن، نحشيها بالجبنة، نشويها ونقلبها ونسقيها بالقطر.',
            ],
        ];
    }

    public function index()
    {
        $recipes = $this->recipes();

        return view('recipes.index', compact('recipes'));
    }

    public function show($id)
    {
        $recipe = null;

        foreach ($this->recipes() as $item) {
            if ($item['id'] == $id) {
                $recipe = $item;
                break;
            }
        }

        if (!$recipe) {
            abort(404);
        }

        return view('recipes.show', compact('recipe'));
    }
}