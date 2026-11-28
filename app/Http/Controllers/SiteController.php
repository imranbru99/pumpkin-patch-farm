<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\KnowledgeArticle;
use App\Models\Post;
use App\Services\AiService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->take(3)->get();

        return view('pages.home', compact('posts'));
    }

    public function services(): View
    {
        return view('pages.services');
    }

    public function serviceShow(string $slug): View
    {
        $services = $this->serviceCatalog();
        abort_unless(isset($services[$slug]), 404);

        return view('services.show', [
            'slug' => $slug,
            'service' => $services[$slug],
            'services' => $services,
        ]);
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function contactStore(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:180'],
            'phone' => ['nullable', 'string', 'max:40'],
            'subject' => ['nullable', 'string', 'max:180'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        ContactMessage::query()->create($data);

        return back()->with('success', 'Thanks! Fieldember will follow up within one business day.');
    }

    public function blog(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->paginate(9);

        return view('blog.index', compact('posts'));
    }

    public function blogShow(string $slug): View
    {
        $post = Post::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('blog.show', compact('post'));
    }

    public function knowledge(): View
    {
        $articles = KnowledgeArticle::query()->where('is_published', true)->orderBy('category')->orderBy('title')->get()->groupBy('category');

        return view('kb.index', compact('articles'));
    }

    public function knowledgeShow(string $slug): View
    {
        $article = KnowledgeArticle::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('kb.show', compact('article'));
    }

    public function chat(Request $request, AiService $ai)
    {
        $data = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
            'session_id' => ['nullable', 'string', 'max:80'],
        ]);

        $result = $ai->chat($data['message'], $data['session_id'] ?? null);

        return response()->json($result);
    }

    /** @return array<string, array<string, string>> */
    protected function serviceCatalog(): array
    {
        return [
            'pick-your-own' => [
                'title' => 'Pick-Your-Own Pumpkins',
                'summary' => 'Labeled rows for jack-o\'-lantern, pie, and mini varieties.',
                'body' => 'Guests walk mapped rows, pick by size band, and check out with weight or count pricing tracked in the ERP.',
                'image' => 'https://images.unsplash.com/photo-1506919258185-6078bba55d2a?auto=format&fit=crop&w=1600&q=80',
            ],
            'hayride' => [
                'title' => 'Hayride',
                'summary' => 'Wagon loops through patch edges on timed weekend slots.',
                'body' => 'Hayride tickets attach to visit bookings so boarding stays orderly when the lot fills.',
                'image' => 'https://images.unsplash.com/photo-1570197788417-0e82375c9371?auto=format&fit=crop&w=1600&q=80',
            ],
            'corn-maze' => [
                'title' => 'Corn Maze Weekends',
                'summary' => 'Seasonal maze weekends with timed entry windows.',
                'body' => 'Maze capacity is capped per hour so paths stay walkable for families with strollers.',
                'image' => 'https://images.unsplash.com/photo-1567306301408-9b74779a11af?auto=format&fit=crop&w=1600&q=80',
            ],
            'school-field-trip' => [
                'title' => 'School Field Trip',
                'summary' => 'Weekday education stops with wagon and pumpkin bundles.',
                'body' => 'Teachers get arrival windows, chaperone counts, and invoice-ready group pricing.',
                'image' => 'https://images.unsplash.com/photo-1471193945509-9ad0617afabf?auto=format&fit=crop&w=1600&q=80',
            ],
            'photo-props' => [
                'title' => 'Photo Props',
                'summary' => 'Staged wagons, hay bales, and backdrop props for fall photos.',
                'body' => 'Prop zones are staffed on peak Saturdays so lines keep moving.',
                'image' => 'https://images.unsplash.com/photo-1444858291040-58f0b73f2fc7?auto=format&fit=crop&w=1600&q=80',
            ],
            'pie-pumpkin-crate' => [
                'title' => 'Pie Pumpkin Crate',
                'summary' => 'Crate sales of pie pumpkins for bakers and markets.',
                'body' => 'Crates include count and average weight notes for wholesale and market buyers.',
                'image' => 'https://images.unsplash.com/photo-1533090161767-e6ffed986c88?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
