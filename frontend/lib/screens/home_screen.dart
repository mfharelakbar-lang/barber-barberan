import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:go_router/go_router.dart';
import '../features/auth/providers/auth_provider.dart';
import '../features/barbers/providers/barber_provider.dart';
import '../features/services/providers/services_provider.dart';
import '../features/profile/screens/profile_screen.dart';
import '../features/bookings/screens/booking_history_screen.dart';
import '../features/bookings/providers/booking_provider.dart';
import '../features/bookings/data/models/booking_model.dart';

class HomeScreen extends ConsumerStatefulWidget {
  const HomeScreen({super.key});

  @override
  ConsumerState<HomeScreen> createState() => _HomeScreenState();
}

class _HomeScreenState extends ConsumerState<HomeScreen> {
  int _currentIndex = 0;

  @override
  Widget build(BuildContext context) {
    final authState = ref.watch(authProvider);
    final user = authState.value;
    final isBarber = user?.isBarber == true;

    // Body content list
    final List<Widget> pages = isBarber
        ? [
            _buildBarberHomeTab(context, user?.name ?? 'Barber'),
            const ProfileScreen(),
          ]
        : [
            _buildExploreTab(context, user?.name ?? 'Pelanggan'),
            const BookingHistoryScreen(),
            const ProfileScreen(),
          ];

    final maxPages = isBarber ? 2 : 3;
    final activeIndex = _currentIndex >= maxPages ? 0 : _currentIndex;

    return Scaffold(
      bottomNavigationBar: BottomNavigationBar(
        currentIndex: activeIndex,
        onTap: (index) {
          setState(() {
            _currentIndex = index;
          });
        },
        selectedItemColor: const Color(0xFF6366F1),
        unselectedItemColor: Colors.grey,
        showSelectedLabels: true,
        showUnselectedLabels: true,
        type: BottomNavigationBarType.fixed,
        items: isBarber
            ? const [
                BottomNavigationBarItem(
                  icon: Icon(Icons.calendar_today_outlined),
                  activeIcon: Icon(Icons.calendar_today),
                  label: 'Agenda',
                ),
                BottomNavigationBarItem(
                  icon: Icon(Icons.person_outline),
                  activeIcon: Icon(Icons.person),
                  label: 'Profil',
                ),
              ]
            : const [
                BottomNavigationBarItem(
                  icon: Icon(Icons.explore_outlined),
                  activeIcon: Icon(Icons.explore),
                  label: 'Jelajahi',
                ),
                BottomNavigationBarItem(
                  icon: Icon(Icons.calendar_month_outlined),
                  activeIcon: Icon(Icons.calendar_month),
                  label: 'Riwayat',
                ),
                BottomNavigationBarItem(
                  icon: Icon(Icons.person_outline),
                  activeIcon: Icon(Icons.person),
                  label: 'Profil',
                ),
              ],
      ),
      body: SafeArea(
        child: pages[activeIndex],
      ),
    );
  }

  /// Explore Tab: Displays services and barbers list
  Widget _buildExploreTab(BuildContext context, String customerName) {
    final servicesAsync = ref.watch(servicesProvider);
    final barbersAsync = ref.watch(barbersProvider);

    return RefreshIndicator(
      onRefresh: () async {
        ref.invalidate(servicesProvider);
        ref.invalidate(barbersProvider);
      },
      child: SingleChildScrollView(
        physics: const AlwaysScrollableScrollPhysics(),
        padding: const EdgeInsets.all(20.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            // Header
            Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Text(
                      'Halo, $customerName 👋',
                      style: const TextStyle(
                        fontSize: 22,
                        fontWeight: FontWeight.bold,
                        fontFamily: 'Outfit',
                      ),
                    ),
                    const SizedBox(height: 4),
                    const Text(
                      'Pilih layanan & barber favoritmu',
                      style: TextStyle(
                        color: Colors.grey,
                        fontSize: 14,
                        fontFamily: 'Outfit',
                      ),
                    ),
                  ],
                ),
                CircleAvatar(
                  backgroundColor: const Color(0xFF6366F1).withOpacity(0.1),
                  child: const Icon(Icons.notifications_none, color: Color(0xFF6366F1)),
                )
              ],
            ),
            const SizedBox(height: 30),

            // Services Header
            const Text(
              'Layanan Tersedia',
              style: TextStyle(
                fontSize: 18,
                fontWeight: FontWeight.bold,
                fontFamily: 'Outfit',
              ),
            ),
            const SizedBox(height: 12),

            // Services Horizontal List
            SizedBox(
              height: 120,
              child: servicesAsync.when(
                data: (services) => ListView.builder(
                  scrollDirection: Axis.horizontal,
                  itemCount: services.length,
                  itemBuilder: (context, index) {
                    final svc = services[index];
                    return Container(
                      width: 170,
                      margin: const EdgeInsets.only(right: 14),
                      child: Card(
                        child: Padding(
                          padding: const EdgeInsets.all(14.0),
                          child: Column(
                            crossAxisAlignment: CrossAxisAlignment.start,
                            mainAxisAlignment: MainAxisAlignment.spaceBetween,
                            children: [
                              Text(
                                svc.name,
                                maxLines: 1,
                                overflow: TextOverflow.ellipsis,
                                style: const TextStyle(
                                  fontWeight: FontWeight.bold,
                                  fontSize: 14,
                                  fontFamily: 'Outfit',
                                ),
                              ),
                              Text(
                                '${svc.duration} Menit',
                                style: const TextStyle(
                                  color: Colors.grey,
                                  fontSize: 12,
                                  fontFamily: 'Outfit',
                                ),
                              ),
                              Text(
                                'Rp ${svc.price.toStringAsFixed(0).replaceAllMapped(RegExp(r'(\d{1,3})(?=(\d{3})+(?!\d))'), (Match m) => '${m[1]}.')}',
                                style: const TextStyle(
                                  color: Color(0xFF10B981),
                                  fontWeight: FontWeight.bold,
                                  fontSize: 14,
                                  fontFamily: 'Outfit',
                                ),
                              ),
                            ],
                          ),
                        ),
                      ),
                    );
                  },
                ),
                loading: () => const Center(child: CircularProgressIndicator()),
                error: (err, _) => Center(
                  child: Text(
                    'Gagal memuat layanan.',
                    style: TextStyle(color: Colors.red[700], fontSize: 13),
                  ),
                ),
              ),
            ),
            const SizedBox(height: 30),

            // Barbers Header
            Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                const Text(
                  'Barber Terbaik Kami',
                  style: TextStyle(
                    fontSize: 18,
                    fontWeight: FontWeight.bold,
                    fontFamily: 'Outfit',
                  ),
                ),
                TextButton(
                  onPressed: () => context.push('/booking'),
                  child: const Text('Booking Sekarang'),
                ),
              ],
            ),
            const SizedBox(height: 12),

            // Barbers Vertical List
            barbersAsync.when(
              data: (barbers) => ListView.builder(
                shrinkWrap: true,
                physics: const NeverScrollableScrollPhysics(),
                itemCount: barbers.length,
                itemBuilder: (context, index) {
                  final barber = barbers[index];
                  return Card(
                    margin: const EdgeInsets.only(bottom: 14),
                    child: InkWell(
                      onTap: () => context.push('/barber/${barber.id}'),
                      borderRadius: BorderRadius.circular(16),
                      child: Padding(
                        padding: const EdgeInsets.all(14.0),
                        child: Row(
                          children: [
                            // Barber Photo
                            ClipRRect(
                              borderRadius: BorderRadius.circular(12),
                              child: barber.photo != null
                                  ? Image.network(
                                      barber.photo!,
                                      width: 65,
                                      height: 65,
                                      fit: BoxFit.cover,
                                      errorBuilder: (_, _, _) => _buildDefaultAvatar(barber.name),
                                    )
                                  : _buildDefaultAvatar(barber.name),
                            ),
                            const SizedBox(width: 14),

                            // Detail Info
                            Expanded(
                              child: Column(
                                crossAxisAlignment: CrossAxisAlignment.start,
                                children: [
                                  Text(
                                    barber.name,
                                    style: const TextStyle(
                                      fontWeight: FontWeight.bold,
                                      fontSize: 15,
                                      fontFamily: 'Outfit',
                                    ),
                                  ),
                                  const SizedBox(height: 4),
                                  Text(
                                    barber.speciality,
                                    style: const TextStyle(
                                      color: Colors.grey,
                                      fontSize: 12,
                                      fontFamily: 'Outfit',
                                    ),
                                  ),
                                  const SizedBox(height: 6),
                                  Row(
                                    children: [
                                      const Icon(Icons.star, color: Colors.amber, size: 15),
                                      const SizedBox(width: 4),
                                      Text(
                                        barber.rating.toStringAsFixed(1),
                                        style: const TextStyle(
                                          fontWeight: FontWeight.bold,
                                          fontSize: 12,
                                          fontFamily: 'Outfit',
                                        ),
                                      ),
                                      const SizedBox(width: 10),
                                      Text(
                                        '${barber.experience} Tahun Pengalaman',
                                        style: const TextStyle(
                                          color: Colors.grey,
                                          fontSize: 11,
                                          fontFamily: 'Outfit',
                                        ),
                                      ),
                                    ],
                                  ),
                                ],
                              ),
                            ),
                            
                            const Icon(Icons.chevron_right, color: Colors.grey),
                          ],
                        ),
                      ),
                    ),
                  );
                },
              ),
              loading: () => const Center(child: CircularProgressIndicator()),
              error: (err, _) => Center(
                child: Text(
                  'Gagal memuat barber.',
                  style: TextStyle(color: Colors.red[700], fontSize: 13),
                ),
              ),
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildBarberHomeTab(BuildContext context, String barberName) {
    final bookingsAsync = ref.watch(bookingsProvider);

    return RefreshIndicator(
      onRefresh: () async {
        ref.read(bookingsProvider.notifier).fetchBookings();
      },
      child: SingleChildScrollView(
        physics: const AlwaysScrollableScrollPhysics(),
        padding: const EdgeInsets.all(20.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            // Header
            Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Text(
                      'Halo, Barber $barberName ✂️',
                      style: const TextStyle(
                        fontSize: 22,
                        fontWeight: FontWeight.bold,
                        fontFamily: 'Outfit',
                      ),
                    ),
                    const SizedBox(height: 4),
                    const Text(
                      'Kelola jadwal & status pangkas hari ini',
                      style: TextStyle(
                        color: Colors.grey,
                        fontSize: 14,
                        fontFamily: 'Outfit',
                      ),
                    ),
                  ],
                ),
                CircleAvatar(
                  backgroundColor: const Color(0xFF6366F1).withOpacity(0.1),
                  child: const Icon(Icons.cut_outlined, color: Color(0xFF6366F1)),
                )
              ],
            ),
            const SizedBox(height: 30),

            const Text(
              'Agenda Booking Anda',
              style: TextStyle(
                fontSize: 18,
                fontWeight: FontWeight.bold,
                fontFamily: 'Outfit',
              ),
            ),
            const SizedBox(height: 12),

            bookingsAsync.when(
              data: (bookings) {
                if (bookings.isEmpty) {
                  return const Center(
                    child: Padding(
                      padding: EdgeInsets.symmetric(vertical: 40.0),
                      child: Text(
                        'Belum ada jadwal booking yang dipesan.',
                        style: TextStyle(color: Colors.grey, fontFamily: 'Outfit'),
                      ),
                    ),
                  );
                }

                return ListView.builder(
                  shrinkWrap: true,
                  physics: const NeverScrollableScrollPhysics(),
                  itemCount: bookings.length,
                  itemBuilder: (context, index) {
                    final booking = bookings[index];
                    return Card(
                      margin: const EdgeInsets.only(bottom: 14),
                      child: Padding(
                        padding: const EdgeInsets.all(16.0),
                        child: Column(
                          crossAxisAlignment: CrossAxisAlignment.start,
                          children: [
                            Row(
                              mainAxisAlignment: MainAxisAlignment.spaceBetween,
                              children: [
                                Text(
                                  booking.bookingCode,
                                  style: const TextStyle(
                                    fontWeight: FontWeight.bold,
                                    color: Color(0xFF6366F1),
                                    fontFamily: 'Outfit',
                                  ),
                                ),
                                _buildStatusBadge(booking.status),
                              ],
                            ),
                            const Divider(height: 24),
                            Text(
                              booking.serviceName,
                              style: const TextStyle(
                                  fontSize: 16,
                                  fontWeight: FontWeight.bold,
                                  fontFamily: 'Outfit'),
                            ),
                            const SizedBox(height: 8),
                            _buildInfoRow(Icons.person_outline, 'Pelanggan: ${booking.customerName}'),
                            const SizedBox(height: 4),
                            _buildInfoRow(Icons.access_time, 'Waktu: ${booking.bookingTime} - ${booking.endTime} (${booking.bookingDate})'),
                            if (booking.notes?.isNotEmpty == true) ...[
                              const SizedBox(height: 10),
                              Container(
                                width: double.infinity,
                                padding: const EdgeInsets.all(10),
                                decoration: BoxDecoration(
                                  color: const Color(0xFFF1F5F9),
                                  borderRadius: BorderRadius.circular(8),
                                ),
                                child: Text(
                                  'Catatan: ${booking.notes}',
                                  style: const TextStyle(fontSize: 12, color: Colors.black87, fontFamily: 'Outfit'),
                                ),
                              ),
                            ],
                            const SizedBox(height: 16),
                            
                            // Status Action Buttons
                            _buildBarberActionButtons(context, booking),
                          ],
                        ),
                      ),
                    );
                  },
                );
              },
              loading: () => const Center(child: CircularProgressIndicator()),
              error: (err, _) => Center(
                child: Text('Gagal memuat agenda: $err', style: const TextStyle(color: Colors.red, fontFamily: 'Outfit')),
              ),
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildInfoRow(IconData icon, String text) {
    return Row(
      children: [
        Icon(icon, size: 16, color: Colors.grey),
        const SizedBox(width: 6),
        Expanded(
          child: Text(
            text,
            style: const TextStyle(color: Colors.grey, fontSize: 13, fontFamily: 'Outfit'),
          ),
        ),
      ],
    );
  }

  Widget _buildStatusBadge(String status) {
    Color color = Colors.grey;
    Color bg = const Color(0xFFF1F5F9);

    if (status == 'Pending') {
      color = Colors.amber[700]!;
      bg = Colors.amber[50]!;
    } else if (status == 'Confirmed') {
      color = Colors.blue[700]!;
      bg = Colors.blue[50]!;
    } else if (status == 'On Progress') {
      color = Colors.orange[700]!;
      bg = Colors.orange[50]!;
    } else if (status == 'Completed') {
      color = Colors.green[700]!;
      bg = Colors.green[50]!;
    } else if (status == 'Cancelled') {
      color = Colors.red[700]!;
      bg = Colors.red[50]!;
    }

    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 4),
      decoration: BoxDecoration(
        color: bg,
        borderRadius: BorderRadius.circular(20),
      ),
      child: Text(
        status,
        style: TextStyle(
          fontSize: 11,
          fontWeight: FontWeight.bold,
          color: color,
          fontFamily: 'Outfit',
        ),
      ),
    );
  }

  Widget _buildBarberActionButtons(BuildContext context, BookingModel booking) {
    if (booking.status == 'Completed' || booking.status == 'Cancelled') {
      return const SizedBox.shrink();
    }

    String nextStatus = '';
    String label = '';
    Color color = const Color(0xFF6366F1);

    if (booking.status == 'Pending') {
      nextStatus = 'Confirmed';
      label = 'Konfirmasi Reservasi';
      color = Colors.blue;
    } else if (booking.status == 'Confirmed') {
      nextStatus = 'On Progress';
      label = 'Mulai Pengerjaan';
      color = Colors.orange;
    } else if (booking.status == 'On Progress') {
      nextStatus = 'Completed';
      label = 'Selesai Pangkas';
      color = Colors.green;
    }

    return Row(
      children: [
        Expanded(
          child: ElevatedButton(
            onPressed: () {
              ref.read(bookingsProvider.notifier).updateBookingStatus(
                booking.id,
                nextStatus,
                onError: (err) {
                  ScaffoldMessenger.of(context).showSnackBar(
                    SnackBar(content: Text(err), backgroundColor: Colors.red),
                  );
                },
                onSuccess: () {
                  ScaffoldMessenger.of(context).showSnackBar(
                    SnackBar(content: Text('Status reservasi diperbarui ke $nextStatus'), backgroundColor: Colors.green),
                  );
                },
              );
            },
            style: ElevatedButton.styleFrom(
              backgroundColor: color,
              foregroundColor: Colors.white,
              padding: const EdgeInsets.symmetric(vertical: 12),
            ),
            child: Text(label),
          ),
        ),
        if (booking.status == 'Pending' || booking.status == 'Confirmed') ...[
          const SizedBox(width: 10),
          OutlinedButton(
            onPressed: () {
              ref.read(bookingsProvider.notifier).updateBookingStatus(
                booking.id,
                'Cancelled',
                onError: (err) {
                  ScaffoldMessenger.of(context).showSnackBar(
                    SnackBar(content: Text(err), backgroundColor: Colors.red),
                  );
                },
                onSuccess: () {
                  ScaffoldMessenger.of(context).showSnackBar(
                    const SnackBar(content: Text('Reservasi ditolak'), backgroundColor: Colors.orange),
                  );
                },
              );
            },
            style: OutlinedButton.styleFrom(
              foregroundColor: Colors.red,
              side: const BorderSide(color: Colors.red),
              padding: const EdgeInsets.symmetric(vertical: 12),
            ),
            child: const Text('Tolak'),
          ),
        ],
      ],
    );
  }

  Widget _buildDefaultAvatar(String name) {
    return Container(
      width: 65,
      height: 65,
      color: Colors.grey[200],
      alignment: Alignment.center,
      child: Text(
        name.isNotEmpty ? name.substring(0, 1).toUpperCase() : 'B',
        style: const TextStyle(
          fontSize: 22,
          fontWeight: FontWeight.bold,
          color: Colors.grey,
          fontFamily: 'Outfit',
        ),
      ),
    );
  }
}
