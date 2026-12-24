<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
class BackupController extends Controller
{
    /** JSON export of site content (no passwords / secrets). Admin only via route middleware. */
    public function __invoke()
    {
        $tables = ['settings','services','pricing_plans','projects','blog_posts','testimonials','faqs',
            'messages','leads','client_projects','milestones','portal_files','portal_messages','chatbot_answers','media'];
        $export = ['exported_at' => now()->toIso8601String(), 'app_url' => config('app.url')];
        foreach ($tables as $table) {
            if (Schema::hasTable($table)) $export[$table] = DB::table($table)->get();
        }
        $export['users'] = DB::table('users')->select('id', 'name', 'email', 'role', 'created_at')->get();
        $filename = 'portfolio-backup-' . now()->format('Y-m-d-His') . '.json';
        return response()->json($export)
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }
}
