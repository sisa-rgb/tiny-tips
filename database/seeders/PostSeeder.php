<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\Post;
use App\Models\Category;
use App\Models\User;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first(); // First user as author

        $categories = Category::all()->keyBy('name'); // Fetch categories

        $posts = [
            [
                'title' => 'Simple Newborn Hacks Every Parent Needs',
                'slug' => Str::slug('Simple Newborn Hacks Every Parent Needs'),
                'content' => <<<HTML
<div>
<p>Parenting a newborn can feel overwhelming. With a few simple hacks, it can become easier, safer, and more enjoyable for both parent and baby.</p>
<h4 class="mt-4 p-2 rounded" style="background-color:#FFD93D; color:#333;">🍼 1. Diaper Station Hack</h4>
<p>Keep a portable diaper caddy stocked with diapers, wipes, cream, and a spare outfit in every frequently used room. Saves time during quick diaper changes.</p>
<h4 class="mt-4 p-2 rounded" style="background-color:#FF6F61; color:#fff;">🌙 2. White Noise for Sleep</h4>
<p>A small white noise machine or a fan near the crib helps babies sleep longer and reduces sudden waking from household sounds.</p>
<h4 class="mt-4 p-2 rounded" style="background-color:#4D96FF; color:#fff;">👶 3. Easy Bath Routine</h4>
<p>Fill the sink or tub with warm water before undressing the baby and also prepare all bath supplies within reach to avoid over exposing the baby and resuli in a calm experience .</p>
<h4 class="mt-4 p-2 rounded" style="background-color:#6BCB77; color:#fff;">🧸 4. Soothing Techniques</h4>
<p>Swaddle, gently rock, or use skin-to-skin contact to calm a fussy baby. Routine and a few go-to methods reduce stress for both baby and parent.</p>
<h4 class="mt-4 p-2 rounded" style="background-color:#FFD93D; color:#333;">💡 5. Quick Outfit Hack</h4>
<p>Keep a fresh outfit in a diaper bag or bassinet to avoid frantic searching during messy moments.</p>
</div>
HTML,
                'categories' => ['Newborn Care', 'Parenting Hacks'],
                'featured_image' => 'images/newborn_care.png',
            ],
            [
                'title' => 'DIY Educational Toys',
                'slug' => Str::slug('DIY Educational Toys'),
                'content' => <<<HTML
<div>
<p>Learning through play is essential for child development. You can make simple DIY toys that stimulate creativity and cognitive skills using readily available household stuff.</p>
<h4 class="mt-4 p-2 rounded" style="background-color:#FFD93D; color:#333;">🧩 1. Color Sorting Box</h4>
<p>Use colored cups and matching objects (pom-poms, buttons). Kids learn colors, counting, and sorting while having fun.</p>
<h4 class="mt-4 p-2 rounded" style="background-color:#FF6F61; color:#fff;">🎨 2. DIY Finger Paints</h4>
<p>Mix flour, water, and food coloring to make safe paints. Enhances fine motor skills, creativity, and sensory exploration.</p>
<h4 class="mt-4 p-2 rounded" style="background-color:#4D96FF; color:#fff;">📦 3. Stacking & Nesting Boxes</h4>
<p>Use boxes of different sizes for stacking or nesting. Encourages problem-solving, hand-eye coordination, and spatial awareness.</p>
<h4 class="mt-4 p-2 rounded" style="background-color:#6BCB77; color:#fff;">🎵 4. Homemade Shakers</h4>
<p>Fill small containers with rice or beads to create shakers. Kids explore rhythm, sound, and cause-effect relationships.</p>
</div>
HTML,
                'categories' => ['Fun and Learning Activities'],
                'featured_image' => 'images/diy_toys.png',
            ],
            [
                'title' => 'Parenting Hacks',
                'slug' => Str::slug('Parenting Hacks'),
                'content' => <<<HTML
<div>
<p>Parenting doesn’t have to be complicated. These hacks save time, reduce stress, and make daily routines smoother.</p>
<h4 class="mt-4 p-2 rounded" style="background-color:#FFD93D; color:#333;">⏰ 1. Nighttime Prep</h4>
<p>Prepare everything needed for nighttime routines—diapers, bottles, and pajamas—before the baby goes to bed.</p>
<h4 class="mt-4 p-2 rounded" style="background-color:#FF6F61; color:#fff;">📅 2. Weekly Outfit Planning</h4>
<p>Plan your child’s outfits at the start of the week to save morning and evening chaos and reduce stress.</p>
<h4 class="mt-4 p-2 rounded" style="background-color:#4D96FF; color:#fff;">🛒 3. Snack Stations</h4>
<p>Set up accessible snack stations for toddlers. Encourages independence and healthy eating habits.</p>
<h4 class="mt-4 p-2 rounded" style="background-color:#6BCB77; color:#fff;">📖 4. Storytime Routine</h4>
<p>Reading the same short story every day builds a calming bedtime ritual and boosts language skills.</p>
</div>
HTML,
                'categories' => ['Parenting Hacks'],
                'featured_image' => 'images/parenting_hacks.png',
            ],
            [
                'title' => 'Healthy Finger Foods That Promote Learning',
                'slug' => Str::slug('Healthy Finger Foods That Promote Learning'),
                'content' => <<<HTML
<div>
<p>Introducing finger foods is not just about nutrition — it’s an opportunity for your child to learn, explore, and build important motor skills.</p>
<h4 class="mt-4 p-2 rounded" style="background-color:#FFD93D; color:#333;">🥕 1. Color-Matching Veggie Sticks</h4>
<p>Slice colorful vegetables like carrots, cucumbers, and bell peppers. Create tiny “color stations.” Boosts cognitive development and helps recognize colors.</p>
<h4 class="mt-4 p-2 rounded" style="background-color:#FF6F61; color:#fff;">🧀 2. Cheese & Fruit Shapes</h4>
<p>Use mini cookie cutters to shape cheese slices, melons, and apples into fun shapes. Supports shape recognition and fine motor skills.</p>
<h4 class="mt-4 p-2 rounded" style="background-color:#4D96FF; color:#fff;">🍌 3. Banana “Build-It” Bites</h4>
<p>Cut bananas, strawberries, and blueberries into small chunks. Give toothpicks to build fruity towers. Encourages creativity and hand-eye coordination.</p>
<h4 class="mt-4 p-2 rounded" style="background-color:#6BCB77; color:#fff;">🥪 4. Mini Sandwich Puzzle</h4>
<p>Cut sandwiches into fun puzzle shapes and let children assemble before eating. Turns lunch into a mini brain exercise.</p>
<h4 class="mt-4 p-2 rounded" style="background-color:#FFD93D; color:#333;">🌈 5. Rainbow Snack Board</h4>
<p>Create a simple rainbow using colorful fruits and vegetables. Ask your child to name each color and taste. Teaches healthy choices and color awareness.</p>
</div>
HTML,
                'categories' => ['Health and Nutrition', 'Fun and Learning Activities'],
                'featured_image' => 'images/finger_foods.png',
            ],
        ];

        foreach ($posts as $data) {
            $post = Post::create([
                'title' => $data['title'],
                'slug' => $data['slug'],
                'content' => $data['content'],
                'user_id' => $user->id,
                'status' => 'published',
                'published_at' => now(),
                'featured_image' => $data['featured_image'],
            ]);

            // Attach categories
            $categoryIds = collect($data['categories'])->map(fn($name) => $categories[$name]->id ?? null)
                ->filter()->all();
            $post->categories()->sync($categoryIds);
        }
    }
}
