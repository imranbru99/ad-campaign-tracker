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

        return back()->with('success', 'Thanks! Slatepeak will follow up within one business day.');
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
            'record' => [
                'title' => 'Ad Campaign Tracker',
                'category' => 'Professional services',
                'blurb' => 'Matter, Opened, Hours, Billable, Amount, Balance',
                'body' => 'Brightfield records Ad Campaign Tracker for Ad Campaign Tracker in Santiago.',
                'image' => '',
            ],
            'party' => [
                'title' => 'Accounts · Ad Campaign Tracker',
                'category' => 'Professional services',
                'blurb' => 'Account, Contact, Owner, Due, Amount, Window end',
                'body' => 'Brightfield records Accounts · Ad Campaign Tracker for Ad Campaign Tracker in Santiago.',
                'image' => '',
            ],
            'cash' => [
                'title' => 'Money · Brightfield',
                'category' => 'Professional services',
                'blurb' => 'Payer, Issued, Tax, Paid, Method, Reference',
                'body' => 'Brightfield records Money · Brightfield for Ad Campaign Tracker in Santiago.',
                'image' => '',
            ],
            'crew' => [
                'title' => 'Crew · Santiago',
                'category' => 'Professional services',
                'blurb' => 'Role title, Shift, Hours this week, Active, Skill, Language',
                'body' => 'Brightfield records Crew · Santiago for Ad Campaign Tracker in Santiago.',
                'image' => '',
            ],
            'supply' => [
                'title' => 'Suppliers · Ad Campaign Tracker',
                'category' => 'Professional services',
                'blurb' => 'Item, Supplier SKU, Supplier contact, Minimum order, Contract until, Tax number',
                'body' => 'Brightfield records Suppliers · Ad Campaign Tracker for Ad Campaign Tracker in Santiago.',
                'image' => '',
            ],
            'diary' => [
                'title' => 'Diary · Brightfield',
                'category' => 'Professional services',
                'blurb' => 'Owner, Location, Closed, Witness, Next step, Happened',
                'body' => 'Brightfield records Diary · Brightfield for Ad Campaign Tracker in Santiago.',
                'image' => '',
            ],
        ];
    }
}
