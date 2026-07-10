import 'package:flutter/foundation.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import '../../../core/providers/global_providers.dart';
import '../data/models/booking_model.dart';
import '../data/repositories/booking_repository.dart';

/// Notifier provider to fetch and manage user bookings
final bookingsProvider = NotifierProvider<BookingsNotifier, AsyncValue<List<BookingModel>>>(() {
  return BookingsNotifier();
});

class BookingsNotifier extends Notifier<AsyncValue<List<BookingModel>>> {
  late final BookingRepository _repository;

  @override
  AsyncValue<List<BookingModel>> build() {
    _repository = ref.watch(bookingRepositoryProvider);
    fetchBookings();
    return const AsyncValue.loading();
  }

  /// Load customer bookings list
  Future<void> fetchBookings() async {
    state = const AsyncValue.loading();
    try {
      final list = await _repository.getBookings();
      state = AsyncValue.data(list);
    } catch (e, st) {
      state = AsyncValue.error(e, st);
    }
  }

  /// Create a new booking reservation
  Future<void> createBooking({
    required int barberId,
    required int serviceId,
    required String bookingDate,
    required String bookingTime,
    String? notes,
    required Function(String) onError,
    required VoidCallback onSuccess,
  }) async {
    try {
      await _repository.createBooking(
        barberId: barberId,
        serviceId: serviceId,
        bookingDate: bookingDate,
        bookingTime: bookingTime,
        notes: notes,
      );
      // Refresh list
      await fetchBookings();
      onSuccess();
    } catch (e) {
      onError(e.toString());
    }
  }

  /// Cancel a booking reservation
  Future<void> cancelBooking(int id, {required Function(String) onError, required VoidCallback onSuccess}) async {
    try {
      await _repository.cancelBooking(id);
      // Refresh list
      await fetchBookings();
      onSuccess();
    } catch (e) {
      onError(e.toString());
    }
  }

  /// Update a booking's status (for barbers)
  Future<void> updateBookingStatus(int id, String status, {required Function(String) onError, required VoidCallback onSuccess}) async {
    try {
      await _repository.updateBookingStatus(id, status);
      // Refresh list
      await fetchBookings();
      onSuccess();
    } catch (e) {
      onError(e.toString());
    }
  }
}

/// Provider structure to pass dynamic query parameters to slots API
class SlotsQuery {
  final int barberId;
  final String date;
  final int serviceId;

  SlotsQuery({
    required this.barberId,
    required this.date,
    required this.serviceId,
  });

  @override
  bool operator ==(Object other) =>
      identical(this, other) ||
      other is SlotsQuery &&
          runtimeType == other.runtimeType &&
          barberId == other.barberId &&
          date == other.date &&
          serviceId == other.serviceId;

  @override
  int get hashCode => barberId.hashCode ^ date.hashCode ^ serviceId.hashCode;
}

/// Family FutureProvider to get slot intervals dynamically
final availableSlotsProvider = FutureProvider.family<List<Map<String, dynamic>>, SlotsQuery>((ref, query) async {
  final repository = ref.watch(barberRepositoryProvider);
  return await repository.getAvailableSlots(
    barberId: query.barberId,
    date: query.date,
    serviceId: query.serviceId,
  );
});
