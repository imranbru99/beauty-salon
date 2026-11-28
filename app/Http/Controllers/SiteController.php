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

        return back()->with('success', 'Thanks! Lumenveil will follow up within one business day.');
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
            'cut-style' => [
                'title' => 'Cut & Style',
                'summary' => 'Consultation-led haircut with finish styling.',
                'body' => 'Lumenveil cuts start with how you wear your hair midweek — not only how it looks wet in the chair.',
                'image' => 'https://images.unsplash.com/photo-1560066984-138dadb4c035?auto=format&fit=crop&w=1600&q=80',
            ],
            'color-service' => [
                'title' => 'Color Service',
                'summary' => 'Full color with formula notes saved to your profile.',
                'body' => 'We write the recipe, timing, and aftercare so your next visit is a refinement, not a restart.',
                'image' => 'https://images.unsplash.com/photo-1522337360788-8b13dee7a37e?auto=format&fit=crop&w=1600&q=80',
            ],
            'balayage-highlights' => [
                'title' => 'Balayage / Highlights',
                'summary' => 'Hand-painted lightening with tone control.',
                'body' => 'Placement follows your part and face shape so grow-out stays intentional.',
                'image' => 'https://images.unsplash.com/photo-1487412947147-5cebf100ffc2?auto=format&fit=crop&w=1600&q=80',
            ],
            'blowout' => [
                'title' => 'Blowout',
                'summary' => 'Smooth finish styling for events or weekly polish.',
                'body' => 'Blowouts are paced for heat protection and lasting shape — not a five-minute rush.',
                'image' => 'https://images.unsplash.com/photo-1595476108010-b4d1f102b1b1?auto=format&fit=crop&w=1600&q=80',
            ],
            'bridal-styling' => [
                'title' => 'Bridal Styling',
                'summary' => 'Trial and day-of hair for weddings and parties.',
                'body' => 'Trials include photos and product notes so day-of matches the vision.',
                'image' => 'https://images.unsplash.com/photo-1516975080664-ed2fc6a32937?auto=format&fit=crop&w=1600&q=80',
            ],
            'scalp-treatment' => [
                'title' => 'Scalp Treatment',
                'summary' => 'Clarifying and soothing scalp care before color or cut.',
                'body' => 'Healthy scalp work supports color longevity and comfort under chemical services.',
                'image' => 'https://images.unsplash.com/photo-1634449577210-349e3c37b7c4?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
