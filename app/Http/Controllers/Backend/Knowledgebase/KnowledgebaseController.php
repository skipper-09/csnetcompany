<?php

namespace App\Http\Controllers\Backend\Knowledgebase;

use App\Http\Controllers\Controller;
use App\Http\Requests\knowledgebaseRequest;
use App\Models\KnowledgeBase;
use Illuminate\Support\Facades\Log;
use Yajra\DataTables\Facades\DataTables;
use Throwable;
use Exception;

class KnowledgebaseController extends Controller
{
    public function index()
    {
        $data = [
            'sidebar' => 'Informasi',
            'page_name' => 'Knowledge Base',
        ];
        return view('backend.knowledgebase.index', $data);
    }

    public function getData()
    {
        $query = KnowledgeBase::all();
        return DataTables::of($query)->addIndexColumn()->addColumn('action', function ($query) {
            $button = '';
            $button .= ' <a href="' . route('backend.knowledgebase.edit', ['id' => $query->id]) . '" class="btn btn-sm btn-success action " data-id=' . $query->id . ' data-type="edit" data-toggle="tooltip" data-placement="bottom" title="Edit Data"><i
                                                        class="fas fa-pen"></i></a>';
            $button .= ' <button class="btn btn-sm btn-danger action" data-id=' . $query->id . ' data-type="delete" data-route="' . route('backend.knowledgebase.delete', ['id' => $query->id]) . '"><i
                                                            class="fas fa-trash"></i></button>';
            return '<div class="d-flex gap-1">' . $button . '</div>';
        })->rawColumns(['action'])->make(true);
    }

    public function create()
    {
        return view('backend.knowledgebase.create', [
            'page_name'  => 'Knowledgebase',
            'categories' => KnowledgeBase::query()->distinct()->orderBy('category')->pluck('category'),
        ]);
    }

    public function store(KnowledgebaseRequest $request)
    {
        try {
            KnowledgeBase::create($request->validated());

            return redirect()
                ->route('backend.knowledgebase')
                ->with('success', 'Berhasil Menambah Knowledge Base');
        } catch (Throwable $e) {
            Log::error('Gagal menambah knowledge base', ['error' => $e->getMessage()]);

            return back()
                ->withInput()
                ->with('error', 'Gagal menambah Knowledge Base. Silakan coba lagi.');
        }
    }

    public function show(string $id)
    {
        $data = [
            'sidebar' => 'Informasi',
            'page_name' => 'Knowledge Base',
            'knowledgebase' => KnowledgeBase::find($id)
        ];
        return view('backend.knowledgebase.edit', $data);
    }

    public function update(KnowledgebaseRequest $request, string $id)
    {
        $data = KnowledgeBase::findOrFail($id);

        try {
            $data->update($request->validated());

            return redirect()
                ->route('backend.knowledgebase')
                ->with('success', 'Berhasil Mengubah Knowledge Base');
        } catch (Throwable $e) {
            Log::error('Gagal update knowledge base', [
                'id'    => $id,
                'error' => $e->getMessage(),
            ]);

            return back()
                ->withInput()
                ->with('error', 'Gagal mengubah Knowledge Base. Silakan coba lagi.');
        }
    }

    public function destroy(string $id)
    {
        try {
            KnowledgeBase::findOrFail($id)->delete();
            //return response
            return response()->json([
                'status' => 'success',
                'success' => true,
                'message' => 'Knowledge Base Berhasil Dihapus!.',
            ]);
        } catch (Exception $e) {
            return response()->json([
                'message' => 'Knowledge Base Tidak Bisa Dihapus Karena Masih digunakan!',
                'trace' => $e->getTrace()
            ]);
        }
    }
}
