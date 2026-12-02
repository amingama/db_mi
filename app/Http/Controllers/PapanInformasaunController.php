<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Notice;
use App\Models\NoticeCategory;
use App\Models\NoticeAttachment;
use App\Models\NoticeRead;
use App\Models\User;
use App\Models\Funcionario;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class PapanInformasaunController extends Controller
{
    /**
     * Display the digital notice board (Lista & Filtru Papan Informasaun)
     */
    public function index(Request $request)
    {
        $user = auth()->user();
        $today = Carbon::now('Asia/Dili')->toDateString();

        $query = Notice::with(['category', 'author', 'attachments'])
            ->withCount(['reads', 'attachments']);

        // Search by title, summary, content, or author
        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->where('titulo', 'like', "%{$s}%")
                  ->orWhere('resumo', 'like', "%{$s}%")
                  ->orWhere('konteudu', 'like', "%{$s}%")
                  ->orWhere('autor_naran', 'like', "%{$s}%")
                  ->orWhere('departamentu', 'like', "%{$s}%");
            });
        }

        // Filter by Category
        if ($request->filled('categoria')) {
            $cat = $request->categoria;
            if (is_numeric($cat)) {
                $query->where('category_id', $cat);
            } else {
                $query->whereHas('category', fn($q) => $q->where('code', $cat));
            }
        }

        // Filter by Importance Level
        if ($request->filled('importance')) {
            $query->where('importance_level', $request->importance);
        }

        // Filter by Department
        if ($request->filled('departamentu')) {
            $query->where('departamentu', $request->departamentu);
        }

        // Filter by Status / Validity
        $statusFilter = $request->get('status', 'ativu');
        if ($statusFilter === 'ativu') {
            $query->where('status', 'Publika')
                  ->where(function ($q) use ($today) {
                      $q->whereNull('data_remata_validade')
                        ->orWhere('data_remata_validade', '>=', $today);
                  });
        } elseif ($statusFilter === 'arkivu') {
            // Expired or explicitly archived notices
            $query->where(function ($q) use ($today) {
                $q->where('status', 'Arkivadu')
                  ->orWhere(function ($sub) use ($today) {
                      $sub->where('status', 'Publika')
                          ->whereNotNull('data_remata_validade')
                          ->where('data_remata_validade', '<', $today);
                  });
            });
        } elseif ($statusFilter === 'rascunhu') {
            if ($user->canManageNotices()) {
                $query->where('status', 'Rascunhu');
                if (!$user->isAdmin()) {
                    $query->where('user_id', $user->id);
                }
            } else {
                $query->whereRaw('1 = 0');
            }
        } elseif ($statusFilter === 'foun') {
            // Unread notices for current user
            $readIds = $user->noticeReads()->pluck('notice_id');
            $query->where('status', 'Publika')
                  ->where(function ($q) use ($today) {
                      $q->whereNull('data_remata_validade')
                        ->orWhere('data_remata_validade', '>=', $today);
                  })
                  ->whereNotIn('id', $readIds);
        }

        // Sorting: Pinned first, then high importance, then latest publication date
        $notices = $query->prioritized()->paginate(9)->withQueryString();

        // Load Categories with active notices count
        $categories = NoticeCategory::where('is_active', true)
            ->withCount(['notices as active_count' => function ($q) use ($today) {
                $q->where('status', 'Publika')
                  ->where(function ($sub) use ($today) {
                      $sub->whereNull('data_remata_validade')
                          ->orWhere('data_remata_validade', '>=', $today);
                  });
            }])
            ->orderBy('id')
            ->get();

        // Statistics for dashboard cards
        $totalAtivu = Notice::where('status', 'Publika')
            ->where(function ($q) use ($today) {
                $q->whereNull('data_remata_validade')
                  ->orWhere('data_remata_validade', '>=', $today);
            })->count();

        $totalUrgenteKritiku = Notice::where('status', 'Publika')
            ->whereIn('importance_level', ['URJENTE', 'KRÍTIKU'])
            ->where(function ($q) use ($today) {
                $q->whereNull('data_remata_validade')
                  ->orWhere('data_remata_validade', '>=', $today);
            })->count();

        $totalArkivadu = Notice::where(function ($q) use ($today) {
            $q->where('status', 'Arkivadu')
              ->orWhere(function ($sub) use ($today) {
                  $sub->where('status', 'Publika')
                      ->whereNotNull('data_remata_validade')
                      ->where('data_remata_validade', '<', $today);
              });
        })->count();

        $totalFoun = $user->unreadNoticesCount();

        // Unique departments list for filter
        $departments = Notice::whereNotNull('departamentu')
            ->where('departamentu', '!=', '')
            ->distinct()
            ->pluck('departamentu')
            ->sort();

        return view('papan_informasaun.index', compact(
            'notices',
            'categories',
            'totalAtivu',
            'totalUrgenteKritiku',
            'totalArkivadu',
            'totalFoun',
            'departments',
            'statusFilter'
        ));
    }

    /**
     * Show detailed view of a notice
     */
    public function show($id)
    {
        $user = auth()->user();
        $notice = Notice::with(['category', 'author', 'approver', 'attachments', 'reads.user'])
            ->findOrFail($id);

        // Security check: Only author or admin can view draft notices
        if ($notice->status === 'Rascunhu') {
            if (!$user->isAdmin() && $notice->user_id !== $user->id) {
                abort(403, 'Avisu ne\'e sei rascunhu hela no seidauk bele asesu.');
            }
        }

        // Increment views count and mark as read
        $notice->increment('views_count');
        $notice->markAsReadBy($user);

        // Related active notices from same category
        $today = Carbon::now('Asia/Dili')->toDateString();
        $relatedNotices = Notice::where('category_id', $notice->category_id)
            ->where('id', '!=', $notice->id)
            ->where('status', 'Publika')
            ->where(function ($q) use ($today) {
                $q->whereNull('data_remata_validade')
                  ->orWhere('data_remata_validade', '>=', $today);
            })
            ->prioritized()
            ->take(3)
            ->get();

        return view('papan_informasaun.show', compact('notice', 'relatedNotices'));
    }

    /**
     * Show form to create new notice
     */
    public function create()
    {
        $user = auth()->user();
        if (!$user->canManageNotices()) {
            abort(403, 'Ita-boot la iha autorizasaun atu publika informasaun iha Papan Digital.');
        }

        $categories = NoticeCategory::where('is_active', true)->orderBy('id')->get();
        
        // Pre-fill department from employee record if available
        $func = $user->getFuncionarioRecord();
        $defaultDept = $func ? ($func->departamento ?? $func->diresaun_nacional ?? $func->diresaun_geral ?? '') : '';
        $defaultCargo = $func ? ($func->kargo_actual ?? $func->cargo ?? '') : '';

        // Distinct departments list for auto-complete/select
        $deptNames1 = \App\Models\Departamento::pluck('naran')->toArray();
        $deptNames2 = Funcionario::whereNotNull('departamento')->distinct()->pluck('departamento')->toArray();
        $departmentsList = collect(array_merge($deptNames1, $deptNames2))->filter()->unique()->sort()->values();

        return view('papan_informasaun.create', compact('categories', 'defaultDept', 'defaultCargo', 'departmentsList'));
    }

    /**
     * Store new notice
     */
    public function store(Request $request)
    {
        $user = auth()->user();
        if (!$user->canManageNotices()) {
            abort(403, 'Ita-boot la iha autorizasaun atu publika informasaun.');
        }

        $request->validate([
            'titulo' => 'required|string|max:255',
            'category_id' => 'required|exists:notice_categories,id',
            'konteudu' => 'required|string',
            'importance_level' => 'required|in:NORMAL,IMPORTANTE,URJENTE,KRÍTIKU',
            'status' => 'required|in:Publika,Rascunhu,Arkivadu',
            'data_publikasaun' => 'nullable|date',
            'data_hahu_validade' => 'nullable|date',
            'data_remata_validade' => 'nullable|date|after_or_equal:data_hahu_validade',
            'featured_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:6144', // 6MB
            'attachments.*' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,jpg,jpeg,png,webp,txt|max:25600', // 25MB each
        ], [
            'titulo.required' => 'Favor preenxe títulu informasaun nian.',
            'category_id.required' => 'Favor hili kategoria informasaun nian.',
            'konteudu.required' => 'Favor hakerek konteúdu kompletu ba anúnsiu.',
            'data_remata_validade.after_or_equal' => 'Data remata validade tenke hanesan ka liu data hahú validade.',
        ]);

        $now = Carbon::now('Asia/Dili');
        $pubDate = $request->data_publikasaun ? Carbon::parse($request->data_publikasaun) : $now->toDateString();
        $pubTime = $now->toTimeString();

        // Handle Banner / Featured Image upload
        $featuredImagePath = null;
        if ($request->hasFile('featured_image')) {
            $img = $request->file('featured_image');
            $dir = public_path('uploads/notices/banners');
            if (!file_exists($dir)) {
                mkdir($dir, 0777, true);
            }
            $imgName = 'banner_' . time() . '_' . Str::random(8) . '.' . strtolower($img->getClientOriginalExtension());
            $img->move($dir, $imgName);
            $featuredImagePath = 'uploads/notices/banners/' . $imgName;
        }

        $summary = $request->resumo ? trim($request->resumo) : Str::limit(strip_tags($request->konteudu), 200);

        $notice = Notice::create([
            'category_id' => $request->category_id,
            'user_id' => $user->id,
            'titulo' => trim($request->titulo),
            'resumo' => $summary,
            'konteudu' => $request->konteudu,
            'importance_level' => $request->importance_level,
            'status' => $request->status,
            'autor_naran' => $request->autor_naran ?: $user->name,
            'departamentu' => $request->departamentu,
            'pozisaun' => $request->pozisaun,
            'target_audience' => $request->target_audience ?: 'Hotu-hotu',
            'data_publikasaun' => $pubDate,
            'oras_publikasaun' => $pubTime,
            'data_hahu_validade' => $request->data_hahu_validade,
            'data_remata_validade' => $request->data_remata_validade,
            'featured_image' => $featuredImagePath,
            'is_pinned' => $request->boolean('is_pinned'),
            'approved_by' => $user->id,
            'approved_at' => now(),
        ]);

        // Handle Attachments
        if ($request->hasFile('attachments')) {
            $attDir = public_path('uploads/notices/attachments');
            if (!file_exists($attDir)) {
                mkdir($attDir, 0777, true);
            }

            foreach ($request->file('attachments') as $file) {
                if ($file->isValid()) {
                    $originalName = $file->getClientOriginalName();
                    $ext = strtolower($file->getClientOriginalExtension());
                    $size = $file->getSize();
                    $savedName = 'doc_' . time() . '_' . Str::random(8) . '.' . $ext;
                    $file->move($attDir, $savedName);

                    NoticeAttachment::create([
                        'notice_id' => $notice->id,
                        'file_path' => 'uploads/notices/attachments/' . $savedName,
                        'file_name' => $originalName,
                        'file_size' => $size,
                        'file_type' => $ext,
                    ]);
                }
            }
        }

        return redirect()->route('papan_informasaun.show', $notice->id)
            ->with('success', 'Informasaun publika ona ho susesu iha Papan Informasaun Digital!');
    }

    /**
     * Show form to edit an existing notice
     */
    public function edit($id)
    {
        $user = auth()->user();
        $notice = Notice::with('attachments')->findOrFail($id);

        if (!$user->isAdmin() && $notice->user_id !== $user->id) {
            abort(403, 'Ita-boot la iha permisáun atu edita informasaun ida-ne\'e.');
        }

        $categories = NoticeCategory::where('is_active', true)->orderBy('id')->get();
        $deptNames1 = \App\Models\Departamento::pluck('naran')->toArray();
        $deptNames2 = Funcionario::whereNotNull('departamento')->distinct()->pluck('departamento')->toArray();
        $departmentsList = collect(array_merge($deptNames1, $deptNames2))->filter()->unique()->sort()->values();

        return view('papan_informasaun.edit', compact('notice', 'categories', 'departmentsList'));
    }

    /**
     * Update existing notice
     */
    public function update(Request $request, $id)
    {
        $user = auth()->user();
        $notice = Notice::findOrFail($id);

        if (!$user->isAdmin() && $notice->user_id !== $user->id) {
            abort(403, 'Ita-boot la iha permisáun atu altera informasaun ida-ne\'e.');
        }

        $request->validate([
            'titulo' => 'required|string|max:255',
            'category_id' => 'required|exists:notice_categories,id',
            'konteudu' => 'required|string',
            'importance_level' => 'required|in:NORMAL,IMPORTANTE,URJENTE,KRÍTIKU',
            'status' => 'required|in:Publika,Rascunhu,Arkivadu',
            'data_publikasaun' => 'nullable|date',
            'data_hahu_validade' => 'nullable|date',
            'data_remata_validade' => 'nullable|date|after_or_equal:data_hahu_validade',
            'featured_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:6144',
            'attachments.*' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,jpg,jpeg,png,webp,txt|max:25600',
        ]);

        $featuredImagePath = $notice->featured_image;
        if ($request->hasFile('featured_image')) {
            $img = $request->file('featured_image');
            $dir = public_path('uploads/notices/banners');
            if (!file_exists($dir)) {
                mkdir($dir, 0777, true);
            }
            $imgName = 'banner_' . time() . '_' . Str::random(8) . '.' . strtolower($img->getClientOriginalExtension());
            $img->move($dir, $imgName);
            $featuredImagePath = 'uploads/notices/banners/' . $imgName;
        }

        $summary = $request->resumo ? trim($request->resumo) : Str::limit(strip_tags($request->konteudu), 200);

        $notice->update([
            'category_id' => $request->category_id,
            'titulo' => trim($request->titulo),
            'resumo' => $summary,
            'konteudu' => $request->konteudu,
            'importance_level' => $request->importance_level,
            'status' => $request->status,
            'autor_naran' => $request->autor_naran ?: $notice->autor_naran,
            'departamentu' => $request->departamentu,
            'pozisaun' => $request->pozisaun,
            'target_audience' => $request->target_audience ?: 'Hotu-hotu',
            'data_publikasaun' => $request->data_publikasaun ?: $notice->data_publikasaun,
            'data_hahu_validade' => $request->data_hahu_validade,
            'data_remata_validade' => $request->data_remata_validade,
            'featured_image' => $featuredImagePath,
            'is_pinned' => $request->boolean('is_pinned'),
        ]);

        // Handle new attachments
        if ($request->hasFile('attachments')) {
            $attDir = public_path('uploads/notices/attachments');
            if (!file_exists($attDir)) {
                mkdir($attDir, 0777, true);
            }

            foreach ($request->file('attachments') as $file) {
                if ($file->isValid()) {
                    $originalName = $file->getClientOriginalName();
                    $ext = strtolower($file->getClientOriginalExtension());
                    $size = $file->getSize();
                    $savedName = 'doc_' . time() . '_' . Str::random(8) . '.' . $ext;
                    $file->move($attDir, $savedName);

                    NoticeAttachment::create([
                        'notice_id' => $notice->id,
                        'file_path' => 'uploads/notices/attachments/' . $savedName,
                        'file_name' => $originalName,
                        'file_size' => $size,
                        'file_type' => $ext,
                    ]);
                }
            }
        }

        return redirect()->route('papan_informasaun.show', $notice->id)
            ->with('success', 'Informasaun atualiza ona ho susesu!');
    }

    /**
     * Delete notice
     */
    public function destroy($id)
    {
        $user = auth()->user();
        $notice = Notice::with('attachments')->findOrFail($id);

        if (!$user->isAdmin() && $notice->user_id !== $user->id) {
            abort(403, 'Ita-boot la iha permisáun atu hamoos informasaun ida-ne\'e.');
        }

        // Remove attachment files
        foreach ($notice->attachments as $att) {
            $fullPath = public_path($att->file_path);
            if (file_exists($fullPath)) {
                @unlink($fullPath);
            }
        }

        // Remove featured image
        if ($notice->featured_image && file_exists(public_path($notice->featured_image))) {
            @unlink(public_path($notice->featured_image));
        }

        $notice->delete();

        return redirect()->route('papan_informasaun.index')
            ->with('success', 'Informasaun hamoos ona husi Papan Digital!');
    }

    /**
     * Download attachment
     */
    public function downloadAttachment($id)
    {
        $attachment = NoticeAttachment::findOrFail($id);
        $fullPath = public_path($attachment->file_path);

        if (!file_exists($fullPath)) {
            return back()->with('error', 'Arkivu ne\'e la eziste ona iha servidór.');
        }

        return response()->download($fullPath, $attachment->file_name);
    }

    /**
     * Delete a single attachment
     */
    public function deleteAttachment($id)
    {
        $user = auth()->user();
        $attachment = NoticeAttachment::with('notice')->findOrFail($id);

        if (!$user->isAdmin() && $attachment->notice->user_id !== $user->id) {
            return response()->json(['status' => 'error', 'message' => 'Sem permisáun.'], 403);
        }

        $fullPath = public_path($attachment->file_path);
        if (file_exists($fullPath)) {
            @unlink($fullPath);
        }

        $attachment->delete();

        return response()->json(['status' => 'success']);
    }

    /**
     * API for unread summary
     */
    public function getUnreadSummary()
    {
        $user = auth()->user();
        return response()->json([
            'status' => 'success',
            'unread_notices' => $user ? $user->unreadNoticesCount() : 0,
        ]);
    }
}
