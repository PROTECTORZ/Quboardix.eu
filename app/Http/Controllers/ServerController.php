<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Server;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ServerController extends Controller
{
    public function create()
    {
        $categories = Category::all();
        return view('add-server', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:discord,website',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string|max:1000',
            'discord_link' => 'required_if:type,discord|nullable|string',
            'website_url' => 'required_if:type,website|nullable|string',
        ]);

        $category = Category::find($request->category_id);

        Server::create([
            'name' => $request->name,
            'type' => $request->type,

            // 🔥 NEW SYSTEM
            'category_id' => $category->id,

            // 🔥 BACKUP (за да не чупим UI)
            'category' => $category->slug,

            'description' => $request->description,
            'user_id' => Auth::id(),
            'discord_link' => $this->formatUrl($request->discord_link, $request->type === 'discord'),
            'website_url' => $this->formatUrl($request->website_url, $request->type === 'website'),
        ]);

        return redirect()->route('dashboard')->with('success', 'Server added!');
    }

    public function index()
    {
        $servers = $this->getRankedServers()
            ->with('categoryRelation')
            ->paginate(6);

        return view('servers', compact('servers'));
    }

    public function search(Request $request)
    {
        $query = $request->q;

        $servers = $this->getRankedServers()
            ->with('categoryRelation')
            ->when($query, function ($q) use ($query) {
                $q->where(function ($sub) use ($query) {
                    $sub->where('name', 'like', "%{$query}%")
                        ->orWhere('description', 'like', "%{$query}%");
                });
            })
            ->paginate(6);

        return view('servers', compact('servers'));
    }

    public function filter(Request $request)
    {
        $categoryId = $request->category;

        $servers = $this->getRankedServers()
            ->with('categoryRelation')
            ->when($categoryId, function ($q) use ($categoryId) {
                $q->where('category_id', $categoryId);
            })
            ->paginate(6);

        return view('servers', compact('servers'));
    }

    public function show(Server $server)
    {
        $server->increment('views');

        return view('server', compact('server'));
    }

    public function bump(Server $server)
    {
        $this->authorizeOwner($server);

        if ($server->last_bump) {
            $nextBump = Carbon::parse($server->last_bump)->addMinutes(60);

            if (now()->lessThan($nextBump)) {
                $remaining = ceil(now()->diffInSeconds($nextBump) / 60);
                return back()->with('error', "Wait {$remaining} minutes to bump!");
            }
        }

        $server->increment('bumps');
        $server->last_bump = now();
        $server->save();

        return back()->with('success', 'Server bumped! 🔥');
    }

    public function vip(Server $server)
    {
        if (!(auth()->user()->is_admin ?? false)) {
            abort(403);
        }

        $server->is_vip = !$server->is_vip;
        $server->save();

        return back()->with('success', 'VIP updated 💎');
    }

    public function edit(Server $server)
    {
        $this->authorizeOwner($server);

        $categories = Category::all();

        return view('servers.edit', compact('server', 'categories'));
    }

    public function update(Request $request, Server $server)
    {
        $this->authorizeOwner($server);

        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:discord,website',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string|max:1000',
            'discord_link' => 'required_if:type,discord|nullable|string',
            'website_url' => 'required_if:type,website|nullable|string',
        ]);

        $category = Category::find($request->category_id);

        $server->update([
            'name' => $request->name,
            'type' => $request->type,
            'category_id' => $category->id,
            'category' => $category->slug,
            'description' => $request->description,
            'discord_link' => $this->formatUrl($request->discord_link, $request->type === 'discord'),
            'website_url' => $this->formatUrl($request->website_url, $request->type === 'website'),
        ]);

        return redirect()->route('dashboard')->with('success', 'Updated!');
    }

    public function destroy(Server $server)
    {
        $this->authorizeOwner($server);

        $server->delete();

        return redirect()->route('dashboard')->with('success', 'Deleted!');
    }

    public function dashboard()
    {
        $servers = Server::where('user_id', auth()->id())
            ->with('categoryRelation')
            ->latest()
            ->get();

        return view('dashboard', compact('servers'));
    }

    private function getRankedServers()
    {
        return Server::query()
            ->select('*')
            ->selectRaw('(bumps * 2 + views) as score')
            ->orderByDesc('is_vip')
            ->orderByDesc('score')
            ->orderByDesc('created_at');
    }

    private function formatUrl($url, $shouldFormat)
    {
        if (!$shouldFormat || !$url) return null;

        return str_starts_with($url, 'http://') || str_starts_with($url, 'https://')
            ? $url
            : 'https://' . $url;
    }

    private function authorizeOwner($server)
    {
        if ($server->user_id !== auth()->id() && !(auth()->user()->is_admin ?? false)) {
            abort(403);
        }
    }
}