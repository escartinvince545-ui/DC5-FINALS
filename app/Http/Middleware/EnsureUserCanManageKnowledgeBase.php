<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserCanManageKnowledgeBase
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user() || ! $request->user()->canManageKnowledgeBase()) {
            abort(403, 'You do not have permission to manage knowledge base content.');
        }

        return $next($request);
    }
}
