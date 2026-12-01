<?php

namespace App\Http\Controllers\Admin;

use App\Enums\TableStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreTableRequest;
use App\Http\Requests\Admin\UpdateTableRequest;
use App\Models\RestaurantTable;
use App\Services\QrCodeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Str;
use Illuminate\View\View;

class RestaurantTableController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct(protected QrCodeService $qrCodeService) {}

    /**
     * Display a listing of the tables.
     */
    public function index(): View
    {
        $tables = RestaurantTable::orderBy('table_number')->paginate(15);

        return view('admin.tables.index', compact('tables'));
    }

    /**
     * Show the form for creating a new table.
     */
    public function create(): View
    {
        return view('admin.tables.create');
    }

    /**
     * Store a newly created table in storage.
     */
    public function store(StoreTableRequest $request): RedirectResponse
    {
        RestaurantTable::create([
            'table_number' => $request->string('table_number'),
            'capacity' => $request->integer('capacity'),
            'qr_token' => Str::random(24),
            'status' => $request->enum('status', TableStatus::class) ?? TableStatus::Tersedia,
        ]);

        return redirect()
            ->route('admin.tables.index')
            ->with('success', 'Meja restoran berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified table.
     */
    public function edit(RestaurantTable $table): View
    {
        return view('admin.tables.edit', compact('table'));
    }

    /**
     * Update the specified table in storage.
     */
    public function update(UpdateTableRequest $request, RestaurantTable $table): RedirectResponse
    {
        $table->update([
            'table_number' => $request->string('table_number'),
            'capacity' => $request->integer('capacity'),
            'status' => $request->enum('status', TableStatus::class),
        ]);

        return redirect()
            ->route('admin.tables.index')
            ->with('success', 'Data meja berhasil diperbarui.');
    }

    /**
     * Display the QR Code print preview for the table.
     */
    public function qrcode(RestaurantTable $table): View
    {
        $svg = $this->qrCodeService->generateSvg($table->order_url, 320);

        return view('admin.tables.qrcode', compact('table', 'svg'));
    }

    /**
     * Download the QR Code SVG file for the table.
     */
    public function downloadQrcode(RestaurantTable $table): Response
    {
        $svg = $this->qrCodeService->generateSvg($table->order_url, 500);
        $filename = Str::slug($table->table_number).'-qrcode.svg';

        return response($svg)
            ->header('Content-Type', 'image/svg+xml')
            ->header('Content-Disposition', 'attachment; filename="'.$filename.'"');
    }

    /**
     * Remove the specified table from storage.
     */
    public function destroy(RestaurantTable $table): RedirectResponse
    {
        $table->delete();

        return redirect()
            ->route('admin.tables.index')
            ->with('success', 'Meja berhasil dihapus.');
    }
}
