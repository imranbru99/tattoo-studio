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

        return back()->with('success', 'Thanks! Inkstitch will follow up about your consult shortly.');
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
            'design-consult' => [
                'title' => 'Design Consult',
                'summary' => 'Placement, size, and style conversation with next steps.',
                'body' => 'Inkstitch consults clarify references and body placement before any deposit locks a date.',
                'image' => 'https://images.unsplash.com/photo-1562962230-16e4623e36ed?auto=format&fit=crop&w=1600&q=80',
            ],
            'fine-line-tattoo' => [
                'title' => 'Fine-Line Tattoo',
                'summary' => 'Delicate linework with healed-care notes.',
                'body' => 'Fine-line sessions prioritize contrast and longevity — not lines that vanish in a year.',
                'image' => 'https://images.unsplash.com/photo-1590245611991-59c0dd2fdedf?auto=format&fit=crop&w=1600&q=80',
            ],
            'blackwork-session' => [
                'title' => 'Blackwork Session',
                'summary' => 'Bold black compositions with staged sessions when needed.',
                'body' => 'Larger blackwork is planned in sittings so healing and saturation stay controlled.',
                'image' => 'https://images.unsplash.com/photo-1611501275019-9b5cda352bdd?auto=format&fit=crop&w=1600&q=80',
            ],
            'color-piece' => [
                'title' => 'Color Piece',
                'summary' => 'Color tattoos with pigment and aftercare tracking.',
                'body' => 'Color work includes light and aftercare guidance for Portland weather and outdoor seasons.',
                'image' => 'https://images.unsplash.com/photo-1611162616475-46b635cb495f?auto=format&fit=crop&w=1600&q=80',
            ],
            'healed-touch-up' => [
                'title' => 'Healed Touch-Up',
                'summary' => 'Touch-ups after full healing windows.',
                'body' => 'We schedule touch-ups after healing — not too early — and document what needs reinforcement.',
                'image' => 'https://images.unsplash.com/photo-1582719471384-894fbb16e074?auto=format&fit=crop&w=1600&q=80',
            ],
            'cover-up-planning' => [
                'title' => 'Cover-Up Planning',
                'summary' => 'Assessment and redesign paths for older work.',
                'body' => 'Cover-ups start with honest assessment of density and color before promising a miracle.',
                'image' => 'https://images.unsplash.com/photo-1568515387631-8b650bbcdb90?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
