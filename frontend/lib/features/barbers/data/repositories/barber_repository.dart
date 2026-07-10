import 'package:dio/dio.dart';
import '../../../../core/constants/api_endpoints.dart';
import '../../../../core/network/dio_client.dart';
import '../models/barber_model.dart';

class BarberRepository {
  final DioClient _dioClient;

  BarberRepository(this._dioClient);

  /// Fetch active barbers
  Future<List<BarberModel>> getBarbers() async {
    try {
      final response = await _dioClient.dio.get(ApiEndpoints.barbers);
      final list = response.data['barbers'] as List;
      return list.map((json) => BarberModel.fromJson(json as Map<String, dynamic>)).toList();
    } on DioException catch (e) {
      throw _handleDioError(e);
    }
  }

  /// Get specific barber details
  Future<BarberModel> getBarberDetails(int id) async {
    try {
      final response = await _dioClient.dio.get(ApiEndpoints.barberDetails(id));
      final data = response.data['barber'] as Map<String, dynamic>;
      return BarberModel.fromJson(data);
    } on DioException catch (e) {
      throw _handleDioError(e);
    }
  }

  /// Fetch available time slots for booking
  Future<List<Map<String, dynamic>>> getAvailableSlots({
    required int barberId,
    required String date,
    required int serviceId,
  }) async {
    try {
      final response = await _dioClient.dio.get(
        ApiEndpoints.availableSlots(barberId),
        queryParameters: {
          'date': date,
          'service_id': serviceId,
        },
      );
      
      final slots = response.data['slots'] as List;
      return slots.map((s) => s as Map<String, dynamic>).toList();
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
    }
    return 'Terjadi kesalahan saat memuat data barber.';
  }
}
