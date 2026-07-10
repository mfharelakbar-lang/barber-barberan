import 'package:dio/dio.dart';
import '../../../../core/constants/api_endpoints.dart';
import '../../../../core/network/dio_client.dart';
import '../models/service_model.dart';

class ServiceRepository {
  final DioClient _dioClient;

  ServiceRepository(this._dioClient);

  /// Fetch all available services
  Future<List<ServiceModel>> getServices() async {
    try {
      final response = await _dioClient.dio.get(ApiEndpoints.services);
      final list = response.data['services'] as List;
      return list.map((json) => ServiceModel.fromJson(json as Map<String, dynamic>)).toList();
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
    return 'Terjadi kesalahan saat memuat data layanan.';
  }
}
