import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:go_router/go_router.dart';
import '../providers/booking_provider.dart';

class BookingDetailScreen extends ConsumerWidget {
  final int bookingId;

  const BookingDetailScreen({super.key, required this.bookingId});

  Color _getStatusColor(String status) {
    switch (status) {
      case 'Pending': return Colors.amber[700]!;
      case 'Confirmed': return Colors.blue[700]!;
      case 'Waiting': return Colors.purple[700]!;
      case 'On Progress': return Colors.orange[700]!;
      case 'Completed': return Colors.green[700]!;
      case 'Cancelled': return Colors.red[700]!;
      default: return Colors.grey;
    }
  }

  Color _getStatusBg(String status) {
    switch (status) {
      case 'Pending': return Colors.amber[50]!;
      case 'Confirmed': return Colors.blue[50]!;
      case 'Waiting': return Colors.purple[50]!;
      case 'On Progress': return Colors.orange[50]!;
      case 'Completed': return Colors.green[50]!;
      case 'Cancelled': return Colors.red[50]!;
      default: return Colors.grey[100]!;
    }
  }

  void _showCancelConfirmation(BuildContext context, WidgetRef ref) {
    showDialog(
      context: context,
      builder: (ctx) => AlertDialog(
        title: const Text('Batalkan Reservasi', style: TextStyle(fontFamily: 'Outfit')),
        content: const Text('Apakah Anda yakin ingin membatalkan reservasi ini?', style: TextStyle(fontFamily: 'Outfit')),
        actions: [
          TextButton(
            onPressed: () => Navigator.pop(ctx),
            child: const Text('Batal'),
          ),
          TextButton(
            onPressed: () {
              Navigator.pop(ctx);
              ref.read(bookingsProvider.notifier).cancelBooking(
                bookingId,
                onError: (err) {
                  ScaffoldMessenger.of(context).showSnackBar(
                    SnackBar(content: Text(err), backgroundColor: Colors.red),
                  );
                },
                onSuccess: () {
                  ScaffoldMessenger.of(context).showSnackBar(
                    const SnackBar(
                      content: Text('Reservasi berhasil dibatalkan.'),
                      backgroundColor: Colors.green,
                    ),
                  );
                  context.pop();
                },
              );
            },
            child: const Text('Ya, Batalkan', style: TextStyle(color: Colors.red)),
          ),
        ],
      ),
    );
  }

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final bookingsState = ref.watch(bookingsProvider);

    // Find the current booking in the list
    final booking = bookingsState.maybeWhen(
      data: (list) {
        try {
          return list.firstWhere((b) => b.id == bookingId);
        } catch (_) {
          return null;
        }
      },
      orElse: () => null,
    );

    if (booking == null) {
      return Scaffold(
        appBar: AppBar(title: const Text('Detail Booking')),
        body: const Center(
          child: Text('Booking tidak ditemukan atau sedang memuat.', style: TextStyle(fontFamily: 'Outfit')),
        ),
      );
    }

    final isCancellable = booking.status != 'Completed' && booking.status != 'Cancelled';

    return Scaffold(
      appBar: AppBar(
        title: const Text('Rincian Booking'),
        leading: IconButton(
          icon: const Icon(Icons.arrow_back),
          onPressed: () => context.pop(),
        ),
      ),
      body: SingleChildScrollView(
        padding: const EdgeInsets.all(24.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.stretch,
          children: [
            // Code & Status Card
            Card(
              child: Padding(
                padding: const EdgeInsets.all(20.0),
                child: Column(
                  children: [
                    const Text(
                      'KODE RESERVASI',
                      style: TextStyle(color: Colors.grey, fontSize: 12, letterSpacing: 1, fontFamily: 'Outfit'),
                    ),
                    const SizedBox(height: 6),
                    Text(
                      booking.bookingCode,
                      style: const TextStyle(
                        fontSize: 22,
                        fontWeight: FontWeight.bold,
                        color: Color(0xFF6366F1),
                        fontFamily: 'Outfit',
                      ),
                    ),
                    const SizedBox(height: 16),
                    Container(
                      padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 6),
                      decoration: BoxDecoration(
                        color: _getStatusBg(booking.status),
                        borderRadius: BorderRadius.circular(20),
                      ),
                      child: Text(
                        booking.status,
                        style: TextStyle(
                          fontSize: 13,
                          fontWeight: FontWeight.bold,
                          color: _getStatusColor(booking.status),
                          fontFamily: 'Outfit',
                        ),
                      ),
                    ),
                  ],
                ),
              ),
            ),
            const SizedBox(height: 20),

            // Booking Details Card
            Card(
              child: Padding(
                padding: const EdgeInsets.all(20.0),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    const Text(
                      'Rincian Pelayanan',
                      style: TextStyle(fontSize: 16, fontWeight: FontWeight.bold, fontFamily: 'Outfit'),
                    ),
                    const Divider(height: 24),
                    
                    _buildDetailRow('Layanan', booking.serviceName),
                    _buildDetailRow('Durasi', '${booking.serviceDuration} Menit'),
                    _buildDetailRow('Biaya', 'Rp ${booking.servicePrice.toStringAsFixed(0).replaceAllMapped(RegExp(r'(\d{1,3})(?=(\d{3})+(?!\d))'), (Match m) => '${m[1]}.')}'),
                    _buildDetailRow('Barber', booking.barberName),
                    _buildDetailRow('Spesialisasi', booking.barberSpeciality),
                    
                    const Divider(height: 24),
                    const Text(
                      'Jadwal Reservasi',
                      style: TextStyle(fontSize: 16, fontWeight: FontWeight.bold, fontFamily: 'Outfit'),
                    ),
                    const Divider(height: 24),

                    _buildDetailRow('Tanggal', booking.bookingDate),
                    _buildDetailRow('Waktu Pangkas', '${booking.bookingTime} - ${booking.endTime}'),
                    
                    const Divider(height: 24),
                    const Text(
                      'Catatan Tambahan',
                      style: TextStyle(fontSize: 14, fontWeight: FontWeight.bold, color: Colors.grey, fontFamily: 'Outfit'),
                    ),
                    const SizedBox(height: 8),
                    Text(
                      booking.notes ?? 'Tidak ada catatan.',
                      style: const TextStyle(color: Colors.black87, fontSize: 13, height: 1.4, fontFamily: 'Outfit'),
                    ),
                  ],
                ),
              ),
            ),
            const SizedBox(height: 36),

            // Cancel Button
            if (isCancellable)
              OutlinedButton(
                onPressed: () => _showCancelConfirmation(context, ref),
                style: OutlinedButton.styleFrom(
                  foregroundColor: Colors.red,
                  side: const BorderSide(color: Colors.red),
                  padding: const EdgeInsets.symmetric(vertical: 16),
                  shape: RoundedRectangleBorder(
                    borderRadius: BorderRadius.circular(12),
                  ),
                ),
                child: const Text(
                  'Batalkan Reservasi',
                  style: TextStyle(fontWeight: FontWeight.bold, fontSize: 16, fontFamily: 'Outfit'),
                ),
              ),
          ],
        ),
      ),
    );
  }

  Widget _buildDetailRow(String label, String value) {
    return Padding(
      padding: const EdgeInsets.only(bottom: 12.0),
      child: Row(
        mainAxisAlignment: MainAxisAlignment.spaceBetween,
        children: [
          Text(label, style: const TextStyle(color: Colors.grey, fontSize: 14, fontFamily: 'Outfit')),
          Text(value, style: const TextStyle(fontWeight: FontWeight.bold, fontSize: 14, fontFamily: 'Outfit')),
        ],
      ),
    );
  }
}
