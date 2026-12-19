<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Service;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth; 

class AppointmentController extends Controller
{
    // Bu müşterinin gördüğü form
    public function create()
    {
        $services = \App\Models\Service::all();
        return view('frontend.appointments.create', compact('services'));
    }

    // Bu senin panelde gördüğün liste
    public function index()
    {
        $procedureResult = DB::select('CALL GetTotalAppointmentsCount()');
        $totalAppointments = $procedureResult[0]->total;

        $appointments = \App\Models\Appointment::with('service')->latest()->get();

        return view('backend.appointments.index', compact('appointments', 'totalAppointments'))
            ->with('info', 'Randevu yönetim paneline hoş geldiniz. Veriler başarıyla listelendi.');
    }

    public function getAvailableSlots(Request $request)
    {
        $date = $request->appointment_date_input; // Kullanıcının seçtiği tarih
        $serviceId = $request->service_id;
        
        $service = Service::find($serviceId);
        $duration = $service->duration_minutes;

        // Çalışma saatlerini tanımlayalım (Örn: 09:00 - 18:00)
        $start = Carbon::parse($date . ' 09:00:00');
        $end = Carbon::parse($date . ' 18:00:00');

        // O günkü dolu randevuları çekelim
        $bookedSlots = Appointment::where('appointment_date', $date)
        ->where('status', '!=', 'cancelled')
        ->get(['start_time', 'end_time']);

        $availableSlots = [];

        // 30'ar dakikalık dilimlerle boşlukları kontrol edelim
        while ($start->copy()->addMinutes($duration) <= $end) {
            $isBooked = false;
            $currentTimeSlot = $start->format('H:i:s'); // Veritabanı formatı genelde H:i:s olur
            
            foreach ($bookedSlots as $slot) {
                // Basit çakışma kontrolü
                if ($start->format('H:i:s') == $slot->start_time) {
                    $isBooked = true;
                    break;
                }
            }

            if (!$isBooked) {
                $availableSlots[] = $start->format('H:i');
            }
            
            $start->addMinutes(30); 
        }
        
        return response()->json($availableSlots);
    }

    public function store(Request $request)
    {
        // 1. Gelen Verileri Doğrulayalım
        $request->validate([
            'service_id'             => 'required',
            'appointment_date_input' => 'required|date|after_or_equal:today',
            'start_time'             => 'required',
            'customer_name'          => 'required|string|max:255',
            'customer_phone'         => 'required|string',
            'vehicle_model'          => 'required|string',
            'plate_number'           => 'required|string',
            'note'                   => 'nullable|string|max:1000',
        ]);

        // 2. Çakışma Kontrolü (Önce Kontrol Et!)
        $exists = \App\Models\Appointment::where('appointment_date', $request->appointment_date_input)
                    ->where('start_time', $request->start_time)
                    ->where('status', '!=', 'cancelled')
                    ->exists();

        if ($exists) {
            return redirect()->back()->withInput()->with('error', 'Seçtiğiniz tarih ve saat dilimi maalesef dolu.');
        }

        // 3. Randevuyu Kaydedelim
        $appointment = new \App\Models\Appointment();
        $appointment->appointment_token = (string) \Illuminate\Support\Str::uuid();
        $appointment->member_id        = auth()->id();
        $appointment->customer_name    = $request->customer_name;
        $appointment->customer_phone   = $request->customer_phone;
        $appointment->vehicle_make     = "Belirtilmedi";
        $appointment->vehicle_model    = $request->vehicle_model;
        $appointment->plate_number     = $request->plate_number;
        $appointment->service_id       = $request->service_id;
        $appointment->note             = $request->note;
        
        // Tarihi buradan alıyoruz
        $appointment->appointment_date = $request->input('appointment_date_input');
        $appointment->start_time       = $request->input('start_time');
        
        // Bitiş saati formatını düzelttik
        $appointment->end_time         = '10:00:00'; 
        $appointment->status           = 'pending';

        $appointment->save();

        return redirect()->back()->with('success', 'Randevunuz başarıyla alındı! Takip Kodunuz: ' . $appointment->appointment_token);
    }

    // Müşterinin kendi panelinde gördüğü randevu listesi
    public function myAppointments()
    {
        $userId = Auth::id();

        $appointments = \App\Models\Appointment::with('service')
            ->where('member_id', $userId)
            ->latest()
            ->get();
        $categories = Category::all();
        $brands = Brand::whereNull('parent_id')->with('childrens')->get();    

        return view('frontend.appointments.index', compact('appointments','categories','brands'));
    }

    public function destroy($id)
    {
        $appointment = \App\Models\Appointment::findOrFail($id);
        $appointment->delete();

        return redirect()->back()->with('swal_success', 'Kayıt başarıyla silindi!');
    }
}