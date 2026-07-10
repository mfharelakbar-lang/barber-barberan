import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:go_router/go_router.dart';
import '../providers/barber_provider.dart';

class BarberDetailScreen extends ConsumerWidget {
  final int barberId;

  const BarberDetailScreen({super.key, required this.barberId});

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final barberDetailsAsync = ref.watch(barberDetailsProvider(barberId));

    return Scaffold(
      appBar: AppBar(
        title: const Text('Detail Barber'),
        leading: IconButton(
          icon: const Icon(Icons.arrow_back),
          onPressed: () => context.pop(),
        ),
      ),
      body: barberDetailsAsync.when(
        data: (barber) => SingleChildScrollView(
          padding: const EdgeInsets.all(24.0),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.stretch,
            children: [
              // Photo or Avatar
              Center(
                child: Container(
                  width: 130,
                  height: 130,
                  decoration: BoxDecoration(
                    shape: BoxShape.circle,
                    boxShadow: [
                      BoxShadow(
                        color: Colors.black.withOpacity(0.08),
                        blurRadius: 16,
                        spreadRadius: 2,
                      )
                    ],
                  ),
                  child: ClipOval(
                    child: barber.photo != null
                        ? Image.network(
                            barber.photo!,
                            fit: BoxFit.cover,
                            errorBuilder: (_, _, _) => _buildDefaultAvatar(barber.name),
                          )
                        : _buildDefaultAvatar(barber.name),
                  ),
                ),
              ),
              const SizedBox(height: 20),

              // Name & Speciality
              Text(
                barber.name,
                textAlign: TextAlign.center,
                style: const TextStyle(
                  fontSize: 22,
                  fontWeight: FontWeight.bold,
                  fontFamily: 'Outfit',
                ),
              ),
              const SizedBox(height: 6),
              Text(
                barber.speciality,
                textAlign: TextAlign.center,
                style: const TextStyle(
                  color: Colors.grey,
                  fontSize: 14,
                  fontWeight: FontWeight.w500,
                  fontFamily: 'Outfit',
                ),
              ),
              const SizedBox(height: 24),

              // Stats Row
              Row(
                mainAxisAlignment: MainAxisAlignment.spaceEvenly,
                children: [
                  _buildStatItem('Rating', barber.rating.toStringAsFixed(1), Icons.star, Colors.amber),
                  _buildStatItem('Pengalaman', '${barber.experience} Thn', Icons.work_history_outlined, Colors.indigo),
                  _buildStatItem('Status', barber.status == 'active' ? 'Aktif' : 'Libur', Icons.check_circle_outline, barber.status == 'active' ? Colors.green : Colors.red),
                ],
              ),
              const SizedBox(height: 32),

              // About Section
              const Text(
                'Tentang Barber',
                style: TextStyle(
                  fontSize: 16,
                  fontWeight: FontWeight.bold,
                  fontFamily: 'Outfit',
                ),
              ),
              const SizedBox(height: 10),
              Text(
                '${barber.name} adalah seorang penata rambut profesional yang berspesialisasi dalam ${barber.speciality}. Memiliki dedikasi tinggi untuk memberikan hasil pangkas rambut terbaik dan layanan paling premium kepada setiap pelanggan.',
                style: const TextStyle(
                  color: Colors.grey,
                  fontSize: 14,
                  height: 1.5,
                  fontFamily: 'Outfit',
                ),
              ),
              const SizedBox(height: 48),

              // Book Button
              ElevatedButton(
                onPressed: () {
                  context.push('/booking');
                },
                child: const Text('Buat Janji Temu'),
              ),
            ],
          ),
        ),
        loading: () => const Center(child: CircularProgressIndicator()),
        error: (err, _) => Center(
          child: Text(
            'Gagal memuat detail barber: $err',
            style: const TextStyle(color: Colors.red, fontFamily: 'Outfit'),
          ),
        ),
      ),
    );
  }

  Widget _buildStatItem(String label, String value, IconData icon, Color color) {
    return Column(
      children: [
        Icon(icon, color: color, size: 24),
        const SizedBox(height: 6),
        Text(
          value,
          style: const TextStyle(
            fontWeight: FontWeight.bold,
            fontSize: 15,
            fontFamily: 'Outfit',
          ),
        ),
        const SizedBox(height: 2),
        Text(
          label,
          style: const TextStyle(
            color: Colors.grey,
            fontSize: 12,
            fontFamily: 'Outfit',
          ),
        ),
      ],
    );
  }

  Widget _buildDefaultAvatar(String name) {
    return Container(
      color: Colors.grey[200],
      alignment: Alignment.center,
      child: Text(
        name.isNotEmpty ? name.substring(0, 1).toUpperCase() : 'B',
        style: const TextStyle(
          fontSize: 42,
          fontWeight: FontWeight.bold,
          color: Colors.grey,
          fontFamily: 'Outfit',
        ),
      ),
    );
  }
}
