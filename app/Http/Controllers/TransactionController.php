<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Barryvdh\DomPDF\Facade\Pdf;

class TransactionController extends Controller
{
    // MENAMPILKAN HALAMAN TRANSAKSI
    public function index()
    {
        $products = Product::all();

        $transactions = Transaction::with('product')
            ->latest()
            ->get();

        return view(
            'transactions.index',
            compact('products', 'transactions')
        );
    }

    // MENYIMPAN BANYAK BARANG
    public function store(Request $request)
    {
        $validated = $request->validate([
            'items' => 'required|array|min:1|max:50',

            'items.*.product_id' => [
                'required',
                'integer',
                'exists:products,id',
                'distinct'
            ],

            'items.*.qty' => [
                'required',
                'integer',
                'min:1'
            ],
        ], [
            'items.required' => 'Silakan tambahkan barang terlebih dahulu.',
            'items.*.product_id.required' => 'Semua buku wajib dipilih.',
            'items.*.product_id.distinct' => 'Buku yang sama tidak boleh dipilih dua kali.',
            'items.*.qty.required' => 'Jumlah barang wajib diisi.',
            'items.*.qty.min' => 'Jumlah barang minimal 1.',
        ]);

        $items = $validated['items'];

        DB::transaction(function () use ($items) {

            $productIds = collect($items)
                ->pluck('product_id')
                ->sort()
                ->values();

            $products = Product::whereIn('id', $productIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            // MEMERIKSA STOK
            foreach ($items as $item) {

                $product = $products->get($item['product_id']);
                $qty = (int) $item['qty'];

                if (!$product) {
                    throw ValidationException::withMessages([
                        'items' => 'Ada produk yang tidak ditemukan.'
                    ]);
                }

                if ($product->stock < $qty) {
                    throw ValidationException::withMessages([
                        'items' => 'Stok buku ' .
                            $product->nama_barang .
                            ' tidak mencukupi. Stok tersedia: ' .
                            $product->stock
                    ]);
                }
            }

            // SIMPAN TRANSAKSI DAN KURANGI STOK
            foreach ($items as $item) {

                $product = $products->get($item['product_id']);
                $qty = (int) $item['qty'];

                Transaction::create([
                    'product_id' => $product->id,
                    'qty' => $qty,
                ]);

                $product->stock = $product->stock - $qty;
                $product->save();
            }
        });

        return redirect()
            ->route('transactions.index')
            ->with(
                'success',
                'Semua barang berhasil disimpan dalam transaksi! 🌸'
            );
    }

    // MENANDAI TRANSAKSI SELESAI
    public function complete(Transaction $transaction)
    {
        $transaction->is_completed = true;
        $transaction->save();

        return redirect()
            ->route('transactions.index')
            ->with('success', 'Transaksi berhasil diselesaikan 🌸');
    }

    // MENGAKTIFKAN KEMBALI TRANSAKSI
    public function restore(Transaction $transaction)
    {
        $transaction->is_completed = false;
        $transaction->save();

        return redirect()
            ->route('transactions.index', ['tab' => 'completed'])
            ->with('success', 'Transaksi berhasil diaktifkan kembali 🌷');
    }

    // MENGHAPUS CATATAN TRANSAKSI
    public function destroy(Transaction $transaction)
    {
        // Stok barang tidak dikembalikan.
        $transaction->delete();

        return redirect()
            ->route('transactions.index')
            ->with('success', 'Catatan transaksi berhasil dihapus 🩷');
    }

    // DOWNLOAD PDF TRANSAKSI SELESAI
    public function downloadPdf(Transaction $transaction)
    {
        // PDF hanya tersedia untuk transaksi selesai
        abort_unless(
            $transaction->is_completed,
            403,
            'Transaksi belum selesai.'
        );

        // Mengambil informasi buku
        $transaction->load('product');

        // Membuat PDF dari template
        $pdf = Pdf::loadView(
            'transactions.pdf',
            compact('transaction')
        );

        $pdf->setPaper('a4', 'portrait');

        // Download PDF
        return $pdf->download(
            'Bukti-Transaksi-Mabook-' . $transaction->id . '.pdf'
        );
    }
}