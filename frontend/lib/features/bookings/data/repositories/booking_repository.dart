import 'package:dio/dio.dart';
import '../../../../core/constants/api_endpoints.dart';
import '../../../../core/network/dio_client.dart';
import '../models/booking_model.dart';

class BookingRepository {
  final DioClient _dioClient;

  BookingRepository(this._dioClient);

  /// Get bookings history for the current customer
  Future<List<BookingModel>> getBookings() async {
    try {
      final response = await _dioClient.dio.get(ApiEndpoints.bookings);
      final list = response.data['bookings'] as List;
      return list.map((json) => BookingModel.fromJson(json as Map<String, dynamic>)).toList();
    } on DioException catch (e) {
      throw _handleDioError(e);
    }
  }

  /// Get specific booking details
  Future<BookingModel> getBookingDetails(int id) async {
    try {
      final response = await _dioClient.dio.get(ApiEndpoints.bookingDetails(id));
      final data = response.data['booking'] as Map<String, dynamic>;
      return BookingModel.fromJson(data);
    } on DioException catch (e) {
      throw _handleDioError(e);
    }
  }

  /// Create a new booking
  Future<BookingModel> createBooking({
    required int barberId,
    required int serviceId,
    required String bookingDate,
    required String bookingTime,
    String? notes,
  }) async {
    try {
      final response = await _dioClient.dio.post(
        ApiEndpoints.bookings,
        data: {
          'barber_id': barberId,
          'service_id': serviceId,
          'booking_date': bookingDate,
          'booking_time': bookingTime,
          'notes': notes,
        },
      );
      final data = response.data['booking'] as Map<String, dynamic>;
      return BookingModel.fromJson(data);
    } on DioException catch (e) {
      throw _handleDioError(e);
    }
  }

  /// Cancel a booking
  Future<BookingModel> cancelBooking(int id) async {
    try {
      final response = await _dioClient.dio.delete(ApiEndpoints.bookingDetails(id));
      final data = response.data['booking'] as Map<String, dynamic>;
      return BookingModel.fromJson(data);
    } on DioException catch (e) {
      throw _handleDioError(e);
    }
  }

  /// Update a booking's status (for barbers)
  Future<BookingModel> updateBookingStatus(int id, String status) async {
    try {
      final response = await _dioClient.dio.put(
        '${ApiEndpoints.bookings}/$id/status',
        data: {
          'status': status,
        },
      );
      final data = response.data['booking'] as Map<String, dynamic>;
      return BookingModel.fromJson(data);
    } on DioException catch (e) {
      throw _handleDioError(e);
    }
  }

  String _handleDioError(DioException e) {
    if (e.response != null && e.response?.data != null) {
      final data = e.response?.data;
      if (data is Map && data.containsKey('message')) {
        return data['message'].toString();
      }
      if (data is Map && data.containsKey('errors')) {
        final errors = data['errors'] as Map;
        final firstError = errors.values.first;
        if (firstError is List && firstError.isNotEmpty) {
          return firstError.first.toString();
        }
      }
    }
    return 'Terjadi kesalahan saat memproses booking. Coba lagi.';
  }
}
