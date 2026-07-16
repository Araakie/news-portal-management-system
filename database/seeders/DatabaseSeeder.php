<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Role;
use App\Models\User;
use App\Models\Category;
use App\Models\Article;
use App\Models\Tag;
use App\Models\MediaAsset;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Roles
        $adminRole = Role::firstOrCreate(['name' => 'Admin']);
        $editorRole = Role::firstOrCreate(['name' => 'Editor']);
        $authorRole = Role::firstOrCreate(['name' => 'Author']);
        $jurnalisRole = Role::firstOrCreate(['name' => 'Jurnalis']);

        // 2. Users
        $admin = User::firstOrCreate(['email' => 'admin@dailypulse.com'], [
            'name' => 'System Admin',
            'password' => Hash::make('password'),
            'role_id' => $adminRole->id,
        ]);

        $editor = User::firstOrCreate(['email' => 'editor@dailypulse.com'], [
            'name' => 'Sarah Editor',
            'password' => Hash::make('password'),
            'role_id' => $editorRole->id,
        ]);

        $author = User::firstOrCreate(['email' => 'author@dailypulse.com'], [
            'name' => 'Alex Author',
            'password' => Hash::make('password'),
            'role_id' => $authorRole->id,
        ]);

        $jurnalis1 = User::firstOrCreate(['email' => 'john@dailypulse.com'], [
            'name' => 'John Reporter',
            'password' => Hash::make('password'),
            'role_id' => $jurnalisRole->id,
        ]);
        
        $jurnalis2 = User::firstOrCreate(['email' => 'jane@dailypulse.com'], [
            'name' => 'Jane Tech',
            'password' => Hash::make('password'),
            'role_id' => $jurnalisRole->id,
        ]);

        // 3. Categories
        $politics = Category::create(['name' => 'Politics', 'slug' => 'politics']);
        $business = Category::create(['name' => 'Business', 'slug' => 'business']);
        $tech = Category::create(['name' => 'Tech', 'slug' => 'tech']);
        $world = Category::create(['name' => 'World', 'slug' => 'world']);

        // 4. Tags
        $tagAI = Tag::create(['name' => 'AI', 'slug' => 'ai']);
        $tagElections = Tag::create(['name' => 'Elections 2024', 'slug' => 'elections-2024']);
        $tagEconomy = Tag::create(['name' => 'Economy', 'slug' => 'economy']);
        $tagSpace = Tag::create(['name' => 'Space Exploration', 'slug' => 'space-exploration']);

        // 5. Media Assets (Using high-quality Unsplash URLs)
        $mediaBreaking = MediaAsset::create(['file_name' => 'breaking.jpg', 'file_path' => 'https://images.unsplash.com/photo-1526304640581-d334cdbbf45e?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80']);
        $mediaTech = MediaAsset::create(['file_name' => 'tech.jpg', 'file_path' => 'https://images.unsplash.com/photo-1518770660439-4636190af475?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80']);
        $mediaEconomy = MediaAsset::create(['file_name' => 'economy.jpg', 'file_path' => 'https://images.unsplash.com/photo-1611974789855-9c2a0a7236a3?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80']);
        $mediaPolitics = MediaAsset::create(['file_name' => 'politics.jpg', 'file_path' => 'https://images.unsplash.com/photo-1540910419892-4a36d2c3266c?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80']);
        $mediaWorld = MediaAsset::create(['file_name' => 'world.jpg', 'file_path' => 'https://images.unsplash.com/photo-1521295121783-8a321d551ad2?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80']);

        // 6. Articles
        
        // Article 1: Breaking News
        $article1 = Article::create([
            'user_id' => $jurnalis1->id,
            'category_id' => $business->id,
            'title' => 'Global Markets Rally as Federal Reserve Signals Rate Cuts',
            'slug' => Str::slug('Global Markets Rally as Federal Reserve Signals Rate Cuts'),
            'content' => 'In an unprecedented move today, global markets saw a massive surge following hints from the Federal Reserve about potential interest rate cuts later this year. Investors are optimistic about the future of the economy. The S&P 500 jumped by 2.5%, marking its best day in over six months.',
            'status' => 'published',
        ]);
        $article1->tags()->attach([$tagEconomy->id]);
        $article1->mediaAssets()->attach($mediaBreaking->id);

        // Article 2: Tech
        $article2 = Article::create([
            'user_id' => $jurnalis2->id,
            'category_id' => $tech->id,
            'title' => 'The Rise of Generative AI: What It Means for Software Development',
            'slug' => Str::slug('The Rise of Generative AI: What It Means for Software Development'),
            'content' => 'Generative AI is transforming the landscape of software engineering. With new tools rolling out daily, developers can now automate mundane tasks and focus on complex problem-solving. But what does this mean for the future of coding jobs?',
            'status' => 'published',
        ]);
        $article2->tags()->attach([$tagAI->id]);
        $article2->mediaAssets()->attach($mediaTech->id);

        // Article 3: Politics
        $article3 = Article::create([
            'user_id' => $jurnalis1->id,
            'category_id' => $politics->id,
            'title' => 'Senate Passes Bipartisan Infrastructure Bill After Heated Debate',
            'slug' => Str::slug('Senate Passes Bipartisan Infrastructure Bill After Heated Debate'),
            'content' => 'After weeks of intense negotiations and late-night sessions, the Senate has finally passed the much-anticipated infrastructure bill. The legislation promises sweeping upgrades to roads, bridges, and broadband networks nationwide.',
            'status' => 'published',
        ]);
        $article3->tags()->attach([$tagElections->id]);
        $article3->mediaAssets()->attach($mediaPolitics->id);

        // Article 4: World
        $article4 = Article::create([
            'user_id' => $jurnalis2->id,
            'category_id' => $world->id,
            'title' => 'New Discoveries on Mars Suggest Ancient Rivers Flowed for Millions of Years',
            'slug' => Str::slug('New Discoveries on Mars Suggest Ancient Rivers Flowed for Millions of Years'),
            'content' => 'Recent data from the Perseverance rover indicates that ancient river systems on Mars were far more extensive and longer-lasting than previously thought. This discovery reignites the debate over whether the red planet once harbored microbial life.',
            'status' => 'published',
        ]);
        $article4->tags()->attach([$tagSpace->id]);
        $article4->mediaAssets()->attach($mediaWorld->id);

        // Article 5: Tech (Pending Review)
        $article5 = Article::create([
            'user_id' => $jurnalis2->id,
            'category_id' => $tech->id,
            'title' => 'Cybersecurity Threats on the Rise in 2024',
            'slug' => Str::slug('Cybersecurity Threats on the Rise in 2024'),
            'content' => 'A new report details how phishing and ransomware attacks have evolved in the early months of 2024, targeting small businesses more frequently.',
            'status' => 'pending_review',
        ]);

        // Article 6: Business (Draft)
        $article6 = Article::create([
            'user_id' => $jurnalis1->id,
            'category_id' => $business->id,
            'title' => 'Draft: Top Startups to Watch',
            'slug' => Str::slug('Draft: Top Startups to Watch'),
            'content' => 'Content goes here.',
            'status' => 'draft',
        ]);
        
        // Article 7: World
        $article7 = Article::create([
            'user_id' => $jurnalis1->id,
            'category_id' => $world->id,
            'title' => 'Global Climate Summit Reaches Historic Agreement on Emissions',
            'slug' => Str::slug('Global Climate Summit Reaches Historic Agreement on Emissions'),
            'content' => 'Leaders from over 190 countries have signed a historic agreement aimed at drastically reducing carbon emissions over the next decade. Environmental groups have praised the accord, though some argue it doesn\'t go far enough to prevent long-term damage.',
            'status' => 'published',
        ]);
        $article7->tags()->attach([$tagEconomy->id]);
        $article7->mediaAssets()->attach($mediaEconomy->id);
    }
}
