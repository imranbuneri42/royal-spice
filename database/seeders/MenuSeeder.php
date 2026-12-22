<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Food;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class MenuSeeder extends Seeder
{
    private function img(string $id): string
    {
        return "https://images.unsplash.com/photo-{$id}?auto=format&fit=crop&w=800&q=70";
    }

    public function run(): void
    {
        $categories = [
            'Breakfast',
            'Lunch',
            'Dinner',
            'Fast Food',
            'Pizza',
            'Burgers',
            'Drinks',
            'Desserts'
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['slug' => Str::slug($category)],
                ['name' => $category, 'is_active' => true]
            );
        }

        $foods = [
            ['Breakfast','Halwa Puri Platter',650,null,'1567620905732-2d1ec7ab7445','Halwa, puri, chana, aloo bhaji, achar',true],
            ['Breakfast','Desi Omelette Paratha',480,null,'1525351484163-7529414344d8','Eggs, onion, green chili, paratha, chai',false],
            ['Lunch','Chicken Biryani',750,650,'1563379091339-03b21ab4a4f8','Basmati rice, chicken, yogurt, biryani masala, raita',true],
            ['Lunch','Beef Pulao',720,null,'1585937421612-70a008356fbe','Beef, rice, cumin, whole spices, salad',false],
            ['Dinner','Chicken Karahi',1800,1590,'1585937421612-70a008356fbe','Chicken, tomatoes, ginger, green chili, fresh coriander',true],
            ['Dinner','Grilled Ribeye Steak',2900,null,'1544025162-d76694265947','Ribeye, garlic butter, rosemary, grilled vegetables',true],
            ['Fast Food','Loaded Fries',450,null,'1573080496219-bb080dd4f877','Fries, cheese sauce, jalapeno, chicken bits',false],
            ['Fast Food','Crispy Chicken Wings',620,null,'1567620905732-2d1ec7ab7445','Chicken wings, spicy coating, garlic dip',false],
            ['Pizza','Chicken Tikka Pizza',1450,null,'1513104890138-7c749659a591','Tikka chicken, mozzarella, onion, capsicum, pizza sauce',true],
            ['Pizza','Pepperoni Supreme',1550,1390,'1565299624946-b28f40a0ae38','Pepperoni, mozzarella, olives, tomato sauce',true],
            ['Burgers','Zinger Burger',690,null,'1568901346375-23c9450c58cd','Crispy zinger fillet, lettuce, cheese, mayo sauce, bun',true],
            ['Burgers','Double Beef Burger',990,null,'1550547660-d9450f859349','Two beef patties, cheddar, pickles, special sauce',false],
            ['Drinks','Mint Margarita',250,null,'1544145945-f90425340c7e','Fresh mint, lemon, soda, crushed ice',false],
            ['Drinks','Mango Lassi',300,null,'1513558161293-cdaf765ed2fd','Mango pulp, yogurt, cardamom',false],
            ['Desserts','Chocolate Lava Cake',550,null,'1578985545062-69928b1d9587','Dark chocolate, butter, eggs, vanilla ice cream',true],
            ['Desserts','Gulab Jamun Duo',350,299,'1565958011703-44f9829ba187','Khoya dumplings, sugar syrup, cardamom',false],
        ];

        foreach ($foods as [$cat, $name, $price, $discount, $image, $ingredients, $popular]) {
            $categoryId = Category::where('slug', Str::slug($cat))->value('id');

            Food::firstOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'category_id' => $categoryId,
                    'name' => $name,
                    'description' => "$name, freshly prepared to order by our kitchen team.",
                    'ingredients' => $ingredients,
                    'price' => $price,
                    'discount_price' => $discount,
                    'image' => $this->img($image),
                    'is_available' => true,
                    'is_popular' => $popular,
                ]
            );
        }
    }
}