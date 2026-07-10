import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:go_router/go_router.dart';
import '../../barbers/providers/barber_provider.dart';
import '../../services/providers/services_provider.dart';
import '../providers/booking_provider.dart';
import '../../services/data/models/service_model.dart';
import '../../barbers/data/models/barber_model.dart';

class BookingScreen extends ConsumerStatefulWidget {
  const BookingScreen({super.key});

  @override
  ConsumerState<BookingScreen> createState() => _BookingScreenState();
}

class _BookingScreenState extends ConsumerState<BookingScreen> {
  ServiceModel? _selectedService;
  BarberModel? _selectedBarber;
  DateTime? _selectedDate;
  String? _selectedTime;
  final _notesController = TextEditingController();
  bool _submitting = false;

  @override
  void dispose() {
    _notesController.dispose();
    super.dispose();
  }

  void _selectDate() async {
    final DateTime? picked = await showDatePicker(
      context: context,
      initialDate: DateTime.now(),
      firstDate: DateTime.now(),
      lastDate: DateTime.now().add(const Duration(days: 30)),
    );
    if (picked != null && picked != _selectedDate) {
      setState(() {
        _selectedDate = picked;
        _selectedTime = null; // reset time slot when date changes
      });
    }
  }

  void _confirmBooking() {
    if (_selectedService == null ||
        _selectedBarber == null ||
        _selectedDate == null ||
        _selectedTime == null) {
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(
          content: Text('Lengkapi semua data terlebih dahulu.'),
          backgroundColor: Colors.orange,
        ),
      );
      return;
    }

    setState(() {
      _submitting = true;
    });

    final dateStr = "${_selectedDate!.year}-${_selectedDate!.month.toString().padLeft(2, '0')}-${_selectedDate!.day.toString().padLeft(2, '0')}";

    ref.read(bookingsProvider.notifier).createBooking(
      barberId: _selectedBarber!.id,
      serviceId: _selectedService!.id,
      bookingDate: dateStr,
      bookingTime: _selectedTime!,
      notes: _notesController.text.trim(),
      onError: (err) {
        setState(() {
          _submitting = false;
        });
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(
            content: Text(err),
            backgroundColor: Colors.red,
          ),
        );
      },
      onSuccess: () {
        setState(() {
          _submitting = false;
        });
        showDialog(
          context: context,
          barrierDismissible: false,
          builder: (ctx) => AlertDialog(
            title: const Text('Reservasi Berhasil', style: TextStyle(fontFamily: 'Outfit')),
            content: const Text('Jadwal pangkas rambut Anda berhasil terpesan.', style: TextStyle(fontFamily: 'Outfit')),
            actions: [
              TextButton(
                onPressed: () {
                  Navigator.pop(ctx);
                  context.go('/');
                },
                child: const Text('Kembali ke Home'),
              ),
            ],
          ),
        );
      },
    );
  }

  @override
  Widget build(BuildContext context) {
    final servicesAsync = ref.watch(servicesProvider);
    final barbersAsync = ref.watch(barbersProvider);

    // Dynamic slot fetching triggers only when date, barber, and service are fully selected
    List<Map<String, dynamic>> slots = [];
    bool slotsLoading = false;
    String slotsError = '';

    if (_selectedService != null && _selectedBarber != null && _selectedDate != null) {
      final dateStr = "${_selectedDate!.year}-${_selectedDate!.month.toString().padLeft(2, '0')}-${_selectedDate!.day.toString().padLeft(2, '0')}";
      final query = SlotsQuery(
        barberId: _selectedBarber!.id,
        date: dateStr,
        serviceId: _selectedService!.id,
      );
      final slotsAsync = ref.watch(availableSlotsProvider(query));
      
      slotsAsync.when(
        data: (data) => slots = data,
        loading: () => slotsLoading = true,
        error: (err, _) => slotsError = err.toString(),
      );
    }

    return Scaffold(
      appBar: AppBar(
        title: const Text('Buat Booking'),
        leading: IconButton(
          icon: const Icon(Icons.arrow_back),
          onPressed: () => context.pop(),
        ),
      ),
      body: SingleChildScrollView(
        padding: const EdgeInsets.all(20.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            // 1. Select Service
            const Text(
              '1. Pilih Layanan',
              style: TextStyle(fontSize: 16, fontWeight: FontWeight.bold, fontFamily: 'Outfit'),
            ),
            const SizedBox(height: 10),
            servicesAsync.when(
              data: (services) => DropdownButtonFormField<ServiceModel>(
                initialValue: _selectedService,
                decoration: const InputDecoration(hintText: '-- Pilih Layanan --'),
                items: services.map((svc) {
                  return DropdownMenuItem(
                    value: svc,
                    child: Text('${svc.name} (${svc.duration}m) - Rp ${svc.price.toStringAsFixed(0)}'),
                  );
                }).toList(),
                onChanged: (svc) {
                  setState(() {
                    _selectedService = svc;
                    _selectedTime = null; // reset time
                  });
                },
              ),
              loading: () => const Center(child: CircularProgressIndicator()),
              error: (err, _) => const Text('Gagal memuat layanan.'),
            ),
            const SizedBox(height: 24),

            // 2. Select Barber
            const Text(
              '2. Pilih Barber',
              style: TextStyle(fontSize: 16, fontWeight: FontWeight.bold, fontFamily: 'Outfit'),
            ),
            const SizedBox(height: 10),
            barbersAsync.when(
              data: (barbers) => DropdownButtonFormField<BarberModel>(
                initialValue: _selectedBarber,
                decoration: const InputDecoration(hintText: '-- Pilih Barber --'),
                items: barbers.map((barber) {
                  return DropdownMenuItem(
                    value: barber,
                    child: Text('${barber.name} (${barber.speciality})'),
                  );
                }).toList(),
                onChanged: (barber) {
                  setState(() {
                    _selectedBarber = barber;
                    _selectedTime = null;
                  });
                },
              ),
              loading: () => const Center(child: CircularProgressIndicator()),
              error: (err, _) => const Text('Gagal memuat barber.'),
            ),
            const SizedBox(height: 24),

            // 3. Select Date
            const Text(
              '3. Pilih Tanggal',
              style: TextStyle(fontSize: 16, fontWeight: FontWeight.bold, fontFamily: 'Outfit'),
            ),
            const SizedBox(height: 10),
            InkWell(
              onTap: _selectDate,
              child: Container(
                padding: const EdgeInsets.symmetric(vertical: 16, horizontal: 16),
                decoration: BoxDecoration(
                  border: Border.all(color: const Color(0xFFE2E8F0)),
                  borderRadius: BorderRadius.circular(12),
                  color: Colors.white,
                ),
                child: Row(
                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                  children: [
                    Text(
                      _selectedDate == null
                          ? 'Pilih Tanggal Booking'
                          : '${_selectedDate!.day.toString().padLeft(2, '0')}/${_selectedDate!.month.toString().padLeft(2, '0')}/${_selectedDate!.year}',
                      style: TextStyle(
                        color: _selectedDate == null ? Colors.grey : Colors.black,
                        fontWeight: FontWeight.w500,
                        fontFamily: 'Outfit',
                      ),
                    ),
                    const Icon(Icons.calendar_today, color: Color(0xFF6366F1), size: 20),
                  ],
                ),
              ),
            ),
            const SizedBox(height: 24),

            // 4. Select Time Slot (Calculated)
            const Text(
              '4. Pilih Jam / Slot Waktu',
              style: TextStyle(fontSize: 16, fontWeight: FontWeight.bold, fontFamily: 'Outfit'),
            ),
            const SizedBox(height: 10),

            if (_selectedService == null || _selectedBarber == null || _selectedDate == null)
              const Center(
                child: Padding(
                  padding: EdgeInsets.symmetric(vertical: 20),
                  child: Text(
                    'Silakan pilih Layanan, Barber, dan Tanggal terlebih dahulu.',
                    textAlign: TextAlign.center,
                    style: TextStyle(color: Colors.grey, fontSize: 13, fontFamily: 'Outfit'),
                  ),
                ),
              )
            else if (slotsLoading)
              const Center(child: Padding(padding: EdgeInsets.symmetric(vertical: 20), child: CircularProgressIndicator()))
            else if (slotsError.isNotEmpty)
              Center(child: Text('Gagal mengambil slot: $slotsError', style: const TextStyle(color: Colors.red, fontFamily: 'Outfit')))
            else if (slots.isEmpty)
              const Center(
                child: Padding(
                  padding: EdgeInsets.symmetric(vertical: 20),
                  child: Text(
                    'Tidak ada slot waktu tersedia pada tanggal ini. Barber libur atau semua slot terisi.',
                    textAlign: TextAlign.center,
                    style: TextStyle(color: Colors.red, fontSize: 13, fontFamily: 'Outfit'),
                  ),
                ),
              )
            else
              GridView.builder(
                shrinkWrap: true,
                physics: const NeverScrollableScrollPhysics(),
                gridDelegate: const SliverGridDelegateWithFixedCrossAxisCount(
                  crossAxisCount: 4,
                  crossAxisSpacing: 10,
                  mainAxisSpacing: 10,
                  childAspectRatio: 2.2,
                ),
                itemCount: slots.length,
                itemBuilder: (context, index) {
                  final timeSlot = slots[index]['time'] as String;
                  final isSelected = _selectedTime == timeSlot;
                  return InkWell(
                    onTap: () {
                      setState(() {
                        _selectedTime = timeSlot;
                      });
                    },
                    borderRadius: BorderRadius.circular(10),
                    child: Container(
                      alignment: Alignment.center,
                      decoration: BoxDecoration(
                        color: isSelected ? const Color(0xFF6366F1) : Colors.white,
                        border: Border.all(
                          color: isSelected ? const Color(0xFF6366F1) : const Color(0xFFE2E8F0),
                        ),
                        borderRadius: BorderRadius.circular(10),
                      ),
                      child: Text(
                        timeSlot,
                        style: TextStyle(
                          color: isSelected ? Colors.white : Colors.black87,
                          fontWeight: FontWeight.bold,
                          fontFamily: 'Outfit',
                        ),
                      ),
                    ),
                  );
                },
              ),

            const SizedBox(height: 24),

            // 5. Notes input field
            const Text(
              '5. Catatan Tambahan (Opsional)',
              style: TextStyle(fontSize: 16, fontWeight: FontWeight.bold, fontFamily: 'Outfit'),
            ),
            const SizedBox(height: 10),
            TextField(
              controller: _notesController,
              maxLines: 3,
              decoration: const InputDecoration(
                hintText: 'Contoh: Ingin pangkas undercut, rambut tipis samping, dsb.',
              ),
            ),
            const SizedBox(height: 36),

            // Confirm Reservation Button
            SizedBox(
              width: double.infinity,
              child: ElevatedButton(
                onPressed: _submitting ? null : _confirmBooking,
                child: _submitting
                    ? const SizedBox(
                        height: 20,
                        width: 20,
                        child: CircularProgressIndicator(
                          strokeWidth: 2,
                          valueColor: AlwaysStoppedAnimation<Color>(Colors.white),
                        ),
                      )
                    : const Text('Konfirmasi Reservasi'),
              ),
            ),
          ],
        ),
      ),
    );
  }
}
