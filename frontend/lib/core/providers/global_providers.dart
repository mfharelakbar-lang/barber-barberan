import 'package:flutter_riverpod/flutter_riverpod.dart';
import '../network/dio_client.dart';
import '../services/secure_storage_service.dart';
import '../../features/auth/data/repositories/auth_repository.dart';
import '../../features/barbers/data/repositories/barber_repository.dart';
import '../../features/services/data/repositories/service_repository.dart';
import '../../features/bookings/data/repositories/booking_repository.dart';

// Services
final secureStorageProvider = Provider<SecureStorageService>((ref) {
  return SecureStorageService();
});

final dioClientProvider = Provider<DioClient>((ref) {
  final secureStorage = ref.watch(secureStorageProvider);
  return DioClient(secureStorage);
});

// Repositories
final authRepositoryProvider = Provider<AuthRepository>((ref) {
  final dioClient = ref.watch(dioClientProvider);
  final secureStorage = ref.watch(secureStorageProvider);
  return AuthRepository(dioClient, secureStorage);
});

final barberRepositoryProvider = Provider<BarberRepository>((ref) {
  final dioClient = ref.watch(dioClientProvider);
  return BarberRepository(dioClient);
});

final serviceRepositoryProvider = Provider<ServiceRepository>((ref) {
  final dioClient = ref.watch(dioClientProvider);
  return ServiceRepository(dioClient);
});

final bookingRepositoryProvider = Provider<BookingRepository>((ref) {
  final dioClient = ref.watch(dioClientProvider);
  return BookingRepository(dioClient);
});
