import 'package:dio/dio.dart';
import '../constants/api_endpoints.dart';
import '../services/secure_storage_service.dart';

class DioClient {
  final Dio dio;
  final SecureStorageService _secureStorage;

  DioClient(this._secureStorage)
      : dio = Dio(
          BaseOptions(
            baseUrl: ApiEndpoints.baseUrl,
            connectTimeout: const Duration(seconds: 15),
            receiveTimeout: const Duration(seconds: 15),
            headers: {
              'Content-Type': 'application/json',
              'Accept': 'application/json',
            },
          ),
        ) {
    _setupInterceptors();
  }

  void _setupInterceptors() {
    dio.interceptors.add(
      InterceptorsWrapper(
        onRequest: (options, handler) async {
          // Fetch token and inject it in header if available
          final token = await _secureStorage.getToken();
          if (token != null) {
            options.headers['Authorization'] = 'Bearer $token';
          }
          return handler.next(options);
        },
        onError: (DioException e, handler) async {
          // Handle token expiry or unauthorized access globally
          if (e.response?.statusCode == 401) {
            await _secureStorage.clearAuth();
          }
          return handler.next(e);
        },
      ),
    );
  }
}
