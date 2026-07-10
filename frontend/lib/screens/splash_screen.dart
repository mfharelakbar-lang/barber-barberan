import 'package:flutter/material.dart';

class SplashScreen extends StatelessWidget {
  const SplashScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return const Scaffold(
      backgroundColor: Color(0xFF0F172A),
      body: Center(
        child: Column(
          mainAxisAlignment: MainAxisAlignment.center,
          children: [
            Icon(
              Icons.content_cut,
              size: 80,
              color: Color(0xFF6366F1),
            ),
            SizedBox(height: 24),
            Text(
              'BARBER BOOKING',
              style: TextStyle(
                color: Colors.white,
                fontSize: 24,
                fontWeight: FontWeight.bold,
                letterSpacing: 2,
                fontFamily: 'Outfit',
              ),
            ),
            SizedBox(height: 8),
            Text(
              'Reservasi Cepat & Mudah',
              style: TextStyle(
                color: Colors.white54,
                fontSize: 14,
                fontFamily: 'Outfit',
              ),
            ),
            SizedBox(height: 48),
            CircularProgressIndicator(
              valueColor: AlwaysStoppedAnimation<Color>(Color(0xFF6366F1)),
            ),
          ],
        ),
      ),
    );
  }
}
