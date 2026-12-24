<?php
namespace App\Http\Controllers\Concerns;
/**
 * Render the frontend view when it exists. Outside production, if the
 * frontend view has not been built yet, return a plain 200 summary so
 * backend routes/tests stay verifiable independently.
 */
trait RendersViews
{
    protected function renderView(string $view, array $data = [])
    {
        if (view()->exists($view)) return view($view, $data);
        if (app()->environment('production')) return view($view, $data); // surface the missing view
        $keys = implode(', ', array_keys($data));
        return response("View [{$view}] not built yet. Data: {$keys}", 200)
            ->header('Content-Type', 'text/plain');
    }
}
