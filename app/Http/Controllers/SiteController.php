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

        return back()->with('success', 'Thanks! Brightgroove will follow up within one business day.');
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
            'preventive-cleaning' => [
                'title' => 'Preventive Cleaning',
                'summary' => 'Adult and teen prophy visits with individualized coaching notes.',
                'body' => 'Brightgroove schedules honest visit lengths so polishing is not rushed past education.',
                'image' => 'https://images.unsplash.com/photo-1606811841689-23dfddce3e95?auto=format&fit=crop&w=1600&q=80',
            ],
            'periodontal-maintenance' => [
                'title' => 'Periodontal Maintenance',
                'summary' => 'Perio recall visits with pocket notes and home-care adjustments.',
                'body' => 'Maintenance visits document sites that need extra attention before the next recall.',
                'image' => 'https://images.unsplash.com/photo-1588776814546-1ffcf47267a5?auto=format&fit=crop&w=1600&q=80',
            ],
            'fluoride-sealants' => [
                'title' => 'Fluoride & Sealants',
                'summary' => 'Risk-based fluoride and sealant applications for kids and adults.',
                'body' => 'We match products to caries risk and chart what was applied for future visits.',
                'image' => 'https://images.unsplash.com/photo-1629909613654-28e377c37b09?auto=format&fit=crop&w=1600&q=80',
            ],
            'whitening-tray-fit' => [
                'title' => 'Whitening Tray Fit',
                'summary' => 'Custom tray impressions and shade coaching with dentist collaboration as needed.',
                'body' => 'Tray fits include wear guidance so sensitivity is managed honestly.',
                'image' => 'https://images.unsplash.com/photo-1598256989800-fe5f95da9787?auto=format&fit=crop&w=1600&q=80',
            ],
            'home-care-coaching' => [
                'title' => 'Home-Care Coaching',
                'summary' => 'Interdental aids, rinse plans, and technique refreshers between visits.',
                'body' => 'Coaching sessions turn recommendations into a short plan patients can keep.',
                'image' => 'https://images.unsplash.com/photo-1609840114035-3c981b782dfe?auto=format&fit=crop&w=1600&q=80',
            ],
            'collaborative-referral' => [
                'title' => 'Collaborative Referral',
                'summary' => 'Warm handoffs to partner dentists for restorative or specialist needs.',
                'body' => 'Referrals include hygiene notes so restorative partners start with context.',
                'image' => 'https://images.unsplash.com/photo-1629909615040-9b0b4c0c8b8a?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
