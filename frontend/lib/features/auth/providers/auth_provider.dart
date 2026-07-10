import 'package:flutter/foundation.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import '../../../core/providers/global_providers.dart';
import '../data/models/user_model.dart';
import '../data/repositories/auth_repository.dart';

/// Provider to manage authentication state
final authProvider = NotifierProvider<AuthNotifier, AsyncValue<UserModel?>>(() {
  return AuthNotifier();
});

class AuthNotifier extends Notifier<AsyncValue<UserModel?>> {
  late final AuthRepository _authRepository;

  @override
  AsyncValue<UserModel?> build() {
    _authRepository = ref.watch(authRepositoryProvider);
    checkAuthentication();
    return const AsyncValue.loading();
  }

  /// Check if the user is already authenticated
  Future<void> checkAuthentication() async {
    state = const AsyncValue.loading();
    try {
      final user = await _authRepository.checkSession();
      state = AsyncValue.data(user);
    } catch (e, st) {
      state = AsyncValue.error(e, st);
    }
  }

  /// Perform user login
  Future<void> login(String email, String password, {required Function(String) onError, required VoidCallback onSuccess}) async {
    state = const AsyncValue.loading();
    try {
      final user = await _authRepository.login(email: email, password: password);
      state = AsyncValue.data(user);
      onSuccess();
    } catch (e) {
      state = const AsyncValue.data(null);
      onError(e.toString());
    }
  }

  /// Perform user registration
  Future<void> register({
    required String name,
    required String email,
    required String password,
    required String passwordConfirmation,
    required Function(String) onError,
    required VoidCallback onSuccess,
  }) async {
    state = const AsyncValue.loading();
    try {
      final user = await _authRepository.register(
        name: name,
        email: email,
        password: password,
        passwordConfirmation: passwordConfirmation,
      );
      state = AsyncValue.data(user);
      onSuccess();
    } catch (e) {
      state = const AsyncValue.data(null);
      onError(e.toString());
    }
  }

  /// Perform user logout
  Future<void> logout() async {
    state = const AsyncValue.loading();
    try {
      await _authRepository.logout();
      state = const AsyncValue.data(null);
    } catch (e, st) {
      state = AsyncValue.error(e, st);
    }
  }
}
