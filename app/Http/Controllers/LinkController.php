<?php

namespace App\Http\Controllers;

use App\Http\Requests\Link\UpdateLinkRequest;
use App\Models\Link;

class LinkController extends Controller
{
    public function index()
    {
        $links = Link::all();
        return $links;
    }

    public function update(UpdateLinkRequest $request, Link $link)
    {
        $link->update($request->validated());

        return $link;
    }

    public function show(Link $link)
    {
        return $link;
    }

    public function showByUrl($url)
    {
        $link = Link::query()->where('url', $url)->firstOrFail();
        return $link;
    }

    public function stats(Link $link)
    {
        $trackings = $link->trackings;

        return [
            'clicks' => $trackings->count() ?? 0,
            'views' => $trackings->count() ?? 0,
        ];
    }

    public function tracks(Link $link)
    {
        return $link->trackings;
    }
}
