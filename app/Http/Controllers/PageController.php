<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PageController extends Controller
{
    /**
     * Menampilkan halaman Kebijakan Pengembalian & Penukaran (Return & Exchange).
     */
    public function returns(): View
    {
        return view('pages.returns');
    }

    /**
     * Menampilkan halaman Tanya Jawab Umum (FAQ).
     */
    public function faq(): View
    {
        return view('pages.faq');
    }

    /**
     * Menampilkan halaman Informasi Pengiriman (Shipping Info).
     */
    public function shipping(): View
    {
        return view('pages.shipping');
    }

    /**
     * Menampilkan halaman Panduan Ukuran (Size Guide).
     */
    public function sizeGuide(): View
    {
        return view('pages.size-guide');
    }

    /**
     * Menampilkan halaman Lacak Status Pesanan (Track Order) beserta hasil pencarian.
     */
    public function trackOrder(Request $request): View
    {
        $orderNumber = trim((string) $request->query('order_number', ''));
        $searched = $orderNumber !== '';
        $order = null;

        if ($searched) {
            $order = Order::where('order_number', $orderNumber)
                ->with(['items.product.category', 'user'])
                ->first();
        }

        return view('pages.track-order', compact('order', 'searched', 'orderNumber'));
    }

    /**
     * Menampilkan halaman Profil Tentang Kami (About YMW).
     */
    public function about(): View
    {
        return view('pages.about');
    }

    /**
     * Menampilkan halaman Peluang Karir (Careers).
     */
    public function careers(): View
    {
        return view('pages.careers');
    }

    /**
     * Menampilkan halaman Editorial & Jurnal Fashion (Journal).
     */
    public function journal(): View
    {
        return view('pages.journal');
    }

    /**
     * Menampilkan halaman Video Promosi YMW Wardrobe (animasi interaktif).
     */
    public function promoVideo(): View
    {
        return view('pages.promo-video');
    }

    /**
     * Memproses langganan newsletter footer.
     */
    public function newsletter(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => 'required|email|max:255',
        ]);

        return redirect()->back()->with('success', __('Terima kasih telah berlangganan newsletter YMW Wardrobe!'));
    }
}
