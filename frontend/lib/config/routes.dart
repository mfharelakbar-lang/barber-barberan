import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:go_router/go_router.dart';
import '../features/auth/providers/auth_provider.dart';
import '../features/auth/screens/login_screen.dart';
import '../features/auth/screens/register_screen.dart';
import '../features/barbers/screens/barber_detail_screen.dart';
import '../features/bookings/screens/booking_screen.dart';
import '../features/bookings/screens/booking_detail_screen.dart';
import '../features/bookings/screens/booking_history_screen.dart';
import '../features/profile/screens/profile_screen.dart';
import '../screens/home_screen.dart';
import '../screens/splash_screen.dart';

final routerProvider = Provider<GoRouter>((ref) {
  // Watch auth state to trigger redirect checks on changes
  final authState = ref.watch(authProvider);

  return GoRouter(
    initialLocation: '/splash',
    routes: [
      GoRoute(
        path: '/splash',
        builder: (context, state) => const SplashScreen(),
      ),
      GoRoute(
        path: '/login',
        builder: (context, state) => const LoginScreen(),
      ),
      GoRoute(
        path: '/register',
        builder: (context, state) => const RegisterScreen(),
      ),
      GoRoute(
        path: '/',
        builder: (context, state) => const HomeScreen(),
      ),
      GoRoute(
        path: '/barber/:id',
        builder: (context, state) {
          final id = int.parse(state.pathParameters['id']!);
          return BarberDetailScreen(barberId: id);
        },
      ),
      GoRoute(
        path: '/booking',
        builder: (context, state) => const BookingScreen(),
      ),
      GoRoute(
        path: '/bookings',
        builder: (context, state) => const BookingHistoryScreen(),
      ),
      GoRoute(
        path: '/booking/:id',
        builder: (context, state) {
          final id = int.parse(state.pathParameters['id']!);
          return BookingDetailScreen(bookingId: id);
        },
      ),
      GoRoute(
        path: '/profile',
        builder: (context, state) => const ProfileScreen(),
      ),
    ],
    redirect: (context, state) {
      final isLoading = authState.isLoading;
      final user = authState.value;

      final isLoggingIn = state.matchedLocation == '/login';
      final isRegistering = state.matchedLocation == '/register';
      final isSplash = state.matchedLocation == '/splash';

      // 1. If checking auth session, hold on splash
      if (isLoading) {
        return isSplash ? null : '/splash';
      }

      // 2. If logged in:
      if (user != null) {
        if (isLoggingIn || isRegistering || isSplash) {
          return '/';
        }
        return null;
      }

      // 3. If logged out:
      if (!isLoggingIn && !isRegistering) {
        return '/login';
      }

      return null;
    },
  );
});
