import 'dart:convert';
import 'package:dio/dio.dart';
import '../../../../core/constants/api_endpoints.dart';
import '../../../../core/network/dio_client.dart';
import '../../../../core/services/secure_storage_service.dart';
import '../models/user_model.dart';

class AuthRepository {
  final DioClient _dioClient;
  final SecureStorageService _secureStorage;

  AuthRepository(this._dioClient, this._secureStorage);

  /// Perform login and cache credentials
  Future<UserModel> login({required String email, required String password}) async {
    try {
      final response = await _dioClient.dio.post(
        ApiEndpoints.login,
        data: {
          'email': email,
          'password': password,
        },
      );

      final token = response.data['token'] as String;
      final userData = response.data['user'] as Map<String, dynamic>;
      final user = UserModel.fromJson(userData);

      // Save to secure storage
      await _secureStorage.saveToken(token);
      await _secureStorage.saveUserData(jsonEncode(userData));

      return user;
    } on DioException catch (e) {
      throw _handleDioError(e);
    }
  }

  /// Perform customer registration
  Future<UserModel> register({
    required String name,
    required String email,
    required String password,
    required String passwordConfirmation,
  }) async {
    try {
      final response = await _dioClient.dio.post(
        ApiEndpoints.register,
        data: {
          'name': name,
          'email': email,
          'password': password,
          'password_confirmation': passwordConfirmation,
        },
      );

      final token = response.data['token'] as String;
      final userData = response.data['user'] as Map<String, dynamic>;
      final user = UserModel.fromJson(userData);

      // Save to secure storage
      await _secureStorage.saveToken(token);
      await _secureStorage.saveUserData(jsonEncode(userData));

      return user;
    } on DioException catch (e) {
      throw _handleDioError(e);
    }
  }

  /// Revoke token and clear local storage
  Future<void> logout() async {
    try {
      await _dioClient.dio.post(ApiEndpoints.logout);
    } catch (_) {
      // Allow logout to proceed locally even if network fails
    } finally {
      await _secureStorage.clearAuth();
    }
  }

  /// Get current session user from secure storage if exists
  Future<UserModel?> checkSession() async {
    final userDataString = await _secureStorage.getUserData();
    final token = await _secureStorage.getToken();
    
    if (token != null && userDataString != null) {
      try {
        final userData = jsonDecode(userDataString) as Map<String, dynamic>;
        return UserModel.fromJson(userData);
      } catch (_) {
        return null;
      }
    }
    return null;
  }

  /// Fetch fresh profile from API
  Future<UserModel> getProfile() async {
    try {
      final response = await _dioClient.dio.get(ApiEndpoints.me);
      final userData = response.data['user'] as Map<String, dynamic>;
      final user = UserModel.fromJson(userData);
      
      // Update cached user data
      await _secureStorage.saveUserData(jsonEncode(userData));
      
      return user;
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
    return 'Terjadi kesalahan koneksi. Silakan coba lagi.';
  }
}
