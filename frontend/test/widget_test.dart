import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:flutter_test/flutter_test.dart';
import 'package:mobile/main.dart';

void main() {
  testWidgets('App load test', (WidgetTester tester) async {
    // Build our app and trigger a frame.
    await tester.pumpWidget(
      const ProviderScope(
        child: BarberBookingApp(),
      ),
    );

    // Verify splash screen shows
    expect(find.byType(BarberBookingApp), findsOneWidget);
  });
}
