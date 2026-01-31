import 'package:flutter/material.dart';

void main() {
  runApp(const CertificateApp());
}

class CertificateApp extends StatelessWidget {
  const CertificateApp({super.key});

  @override
  Widget build(BuildContext context) {
    return MaterialApp(
      title: 'Certificate Verification',
      theme: ThemeData(
        primarySwatch: Colors.blue,
        useMaterial3: true,
      ),
      home: Scaffold(
         appBar: AppBar(
           title: const Text('Certificate Verification'),
           backgroundColor: Colors.blue,
        ),
         body: const Center(
           child: Text(
             'Welcome to Certificate Verification System',
             style: TextStyle(fontSize: 24, fontWeight: FontWeight.bold),
          ),
        ),
      ),
    );
  }
}