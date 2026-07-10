import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:go_router/go_router.dart';
import '../providers/booking_provider.dart';

class BookingHistoryScreen extends ConsumerWidget {
  const BookingHistoryScreen({super.key});

  Color _getStatusColor(String status) {
    switch (status) {
      case 'Pending':
        return Colors.amber[700]!;
      case 'Confirmed':
        return Colors.blue[700]!;
      case 'Waiting':
        return Colors.purple[700]!;
      case 'On Progress':
        return Colors.orange[700]!;
      case 'Completed':
        return Colors.green[700]!;
      case 'Cancelled':
        return Colors.red[700]!;
      default:
        return Colors.grey;
    }
  }

  Color _getStatusBg(String status) {
    switch (status) {
      case 'Pending':
        return Colors.amber[50]!;
      case 'Confirmed':
        return Colors.blue[50]!;
      case 'Waiting':
        return Colors.purple[50]!;
      case 'On Progress':
        return Colors.orange[50]!;
      case 'Completed':
        return Colors.green[50]!;
      case 'Cancelled':
        return Colors.red[50]!;
      default:
        return Colors.grey[100]!;
    }
  }

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final bookingsState = ref.watch(bookingsProvider);

    return Scaffold(
      appBar: AppBar(
        title: const Text('Riwayat Booking'),
        centerTitle: true,
      ),
      body: RefreshIndicator(
        onRefresh: () async {
          ref.read(bookingsProvider.notifier).fetchBookings();
        },
        child: bookingsState.when(
          data: (bookings) {
            if (bookings.isEmpty) {
              return const Center(
                child: Text(
                  'Belum ada riwayat booking.',
                  style: TextStyle(color: Colors.grey, fontSize: 14, fontFamily: 'Outfit'),
                ),
              );
            }

            return ListView.builder(
              padding: const EdgeInsets.all(20.0),
              itemCount: bookings.length,
              itemBuilder: (context, index) {
                final booking = bookings[index];
                return Card(
                  margin: const EdgeInsets.only(bottom: 14),
                  child: InkWell(
                    onTap: () => context.push('/booking/${booking.id}'),
                    borderRadius: BorderRadius.circular(16),
                    child: Padding(
                      padding: const EdgeInsets.all(16.0),
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          // Header: Code and Status
                          Row(
                            mainAxisAlignment: MainAxisAlignment.spaceBetween,
                            children: [
                              Text(
                                booking.bookingCode,
                                style: const TextStyle(
                                  fontWeight: FontWeight.bold,
                                  fontSize: 14,
                                  color: Color(0xFF6366F1),
                                  fontFamily: 'Outfit',
                                ),
                              ),
                              Container(
                                padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 4),
                                decoration: BoxDecoration(
                                  color: _getStatusBg(booking.status),
                                  borderRadius: BorderRadius.circular(20),
                                ),
                                child: Text(
                                  booking.status,
                                  style: TextStyle(
                                    fontSize: 11,
                                    fontWeight: FontWeight.bold,
                                    color: _getStatusColor(booking.status),
                                    fontFamily: 'Outfit',
                                  ),
                                ),
                              ),
                            ],
                          ),
                          const Divider(height: 24, color: Color(0xFFE2E8F0)),

                          // Details: Service & Barber
                          Text(
                            booking.serviceName,
                            style: const TextStyle(
                              fontSize: 16,
                              fontWeight: FontWeight.bold,
                              fontFamily: 'Outfit',
                            ),
                          ),
                          const SizedBox(height: 6),
                          Row(
                            children: [
                              const Icon(Icons.person_outline, size: 16, color: Colors.grey),
                              const SizedBox(width: 6),
                              Text(
                                'Barber: ${booking.barberName}',
                                style: const TextStyle(
                                  color: Colors.grey,
                                  fontSize: 13,
                                  fontFamily: 'Outfit',
                                ),
                              ),
                            ],
                          ),
                          const SizedBox(height: 6),
                          Row(
                            children: [
                              const Icon(Icons.calendar_today_outlined, size: 15, color: Colors.grey),
                              const SizedBox(width: 6),
                              Text(
                                '${booking.bookingDate} (${booking.bookingTime})',
                                style: const TextStyle(
                                  color: Colors.grey,
                                  fontSize: 13,
                                  fontFamily: 'Outfit',
                                ),
                              ),
                            ],
                          ),
                        ],
                      ),
                    ),
                  ),
                );
              },
            );
          },
          loading: () => const Center(child: CircularProgressIndicator()),
          error: (err, _) => Center(
            child: Text(
              'Gagal memuat riwayat booking: $err',
              style: const TextStyle(color: Colors.red, fontFamily: 'Outfit'),
            ),
          ),
        ),
      ),
    );
  }
}
