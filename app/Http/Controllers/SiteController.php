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

        return back()->with('success', 'Thanks! Stepvera will follow up within one business day.');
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
            'movement-disorder-consult' => [
                'title' => 'Movement-Disorder Consult',
                'summary' => 'Neurology consult with UPDRS notes.',
                'body' => 'Stepvera logs Hoehn–Yahr stage on the consult job.',
                'image' => 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1f?auto=format&fit=crop&w=1600&q=80',
            ],
            'gait-lab-assessment' => [
                'title' => 'Gait Lab Assessment',
                'summary' => 'Timed gait and FOG scoring.',
                'body' => 'Gait jobs attach video markers and fall-risk flags.',
                'image' => 'https://images.unsplash.com/photo-1551836022-deb4988cc6c0?auto=format&fit=crop&w=1600&q=80',
            ],
            'dbs-programming-follow-up' => [
                'title' => 'DBS Programming Follow-up',
                'summary' => 'Stimulator checks with programming windows.',
                'body' => 'DBS visits publish next-check dates beside invoices.',
                'image' => 'https://images.unsplash.com/photo-1576091160550-2173dba07ef5?auto=format&fit=crop&w=1600&q=80',
            ],
            'medication-titration-clinic' => [
                'title' => 'Medication Titration Clinic',
                'summary' => 'Levodopa and adjunct titration boards.',
                'body' => 'Titration slots document on/off diaries on the file.',
                'image' => 'https://images.unsplash.com/photo-1551288049-bebda4e38f72?auto=format&fit=crop&w=1600&q=80',
            ],
            'pt-speech-coord' => [
                'title' => 'PT / Speech Coord',
                'summary' => 'Therapy scheduling with SLP handoffs.',
                'body' => 'Therapy jobs store LS VT and PT goals.',
                'image' => 'https://images.unsplash.com/photo-1606811841689-23dfddce3e95?auto=format&fit=crop&w=1600&q=80',
            ],
            'caregiver-education-visit' => [
                'title' => 'Caregiver Education Visit',
                'summary' => 'Family coaching on meds and safety.',
                'body' => 'Education visits publish take-home checklists.',
                'image' => 'https://images.unsplash.com/photo-1532094349884-543bc11b234d?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
