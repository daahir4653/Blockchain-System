import 'package:flutter/material.dart';
import 'package:certificate_verification/screens/home_screen.dart'; 
import 'package:certificate_verification/screens/my_certificates_screen.dart'; 
import 'package:certificate_verification/screens/verification_result_screen.dart';
import 'package:certificate_verification/screens/scanner_screen.dart'; // Ka dhex gal bogga cusub

void main() => runApp(const MyApp());

class MyApp extends StatelessWidget {
  const MyApp({super.key});

  @override
  Widget build(BuildContext context) {
    return MaterialApp(
      debugShowCheckedModeBanner: false,
      home: const HomeScreen(), 
      routes: {
        '/home': (context) => const HomeScreen(),
        '/my_certificates': (context) => const MyCertificatesScreen(),
        '/scanner': (context) => const ScannerScreen(), // Hadda waa la helayaa!
        '/result': (context) => const VerificationResultScreen(), // Kan waa meesha args laga rabo
      },
    );
  }
}