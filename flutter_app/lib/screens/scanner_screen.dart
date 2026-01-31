import 'package:flutter/material.dart';
import 'package:mobile_scanner/mobile_scanner.dart';

class ScannerScreen extends StatefulWidget {
  const ScannerScreen({super.key});

  @override
  State<ScannerScreen> createState() => _ScannerScreenState();
}

class _ScannerScreenState extends State<ScannerScreen> {
  bool _isScanning = true;
  final MobileScannerController _controller = MobileScannerController();

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Scan Certificate QR Code'),
        actions: [
          IconButton(
            icon: Icon(_isScanning ? Icons.pause : Icons.play_arrow),
            onPressed: () {
              setState(() {
                _isScanning = !_isScanning;
              });
              if (_isScanning) {
                _controller.start();
              } else {
                _controller.stop();
              }
            },
          ),
          IconButton(
            icon: const Icon(Icons.flip_camera_android),
            onPressed: () => _controller.switchCamera(),
          ),
        ],
      ),
      body: Column(
        children: [
          Expanded(
            flex: 5,
            child: MobileScanner(
              controller: _controller,
              onDetect: (capture) {
                final List<Barcode> barcodes = capture.barcodes;
                for (final barcode in barcodes) {
                  if (barcode.rawValue != null) {
                    _controller.stop();
                    _processQRCode(barcode.rawValue!);
                    break;
                  }
                }
              },
            ),
          ),
          Expanded(
            flex: 1,
            child: Container(
              width: double.infinity,
              padding: const EdgeInsets.all(16),
              child: Column(
                mainAxisAlignment: MainAxisAlignment.center,
                children: [
                  const Text(
                    'Position QR code within the frame',
                    style: TextStyle(
                      fontSize: 16,
                      fontWeight: FontWeight.w500,
                    ),
                    textAlign: TextAlign.center,
                  ),
                  const SizedBox(height: 8),
                  Text(
                    _isScanning ? 'Scanning...' : 'Paused',
                    style: TextStyle(
                      fontSize: 14,
                      color: _isScanning ? Colors.green : Colors.orange,
                    ),
                  ),
                ],
              ),
            ),
          ),
        ],
      ),
    );
  }

  void _processQRCode(String qrData) {
    try {
      final Map<String, dynamic> qrContent = _parseQRCode(qrData);
      
      Navigator.pushReplacementNamed(
        context,
        '/verification_result',
        arguments: {
          'hash': qrContent['hash'],
          'student_id': qrContent['student_id'],
          'verify_url': qrContent['verify_url'],
        },
      );
    } catch (e) {
      _showErrorDialog('Invalid QR Code format');
      _controller.start();
    }
  }

  Map<String, dynamic> _parseQRCode(String qrData) {
    try {
      if (qrData.startsWith('http')) {
        final Uri uri = Uri.parse(qrData);
        return {
          'hash': uri.queryParameters['hash'] ?? '',
          'student_id': uri.queryParameters['student_id'] ?? '',
          'verify_url': uri.queryParameters['verify_url'] ?? '',
        };
      } else {
        final Map<String, dynamic> data = {};
        final parts = qrData.split('&');
        for (final part in parts) {
          final keyValue = part.split('=');
          if (keyValue.length == 2) {
            data[keyValue[0]] = keyValue[1];
          }
        }
        return data;
      }
    } catch (e) {
      throw Exception('Failed to parse QR code');
    }
  }

  void _showErrorDialog(String message) {
    showDialog(
      context: context,
      builder: (context) => AlertDialog(
        title: const Text('Error'),
        content: Text(message),
        actions: [
          TextButton(
            onPressed: () => Navigator.pop(context),
            child: const Text('OK'),
          ),
        ],
      ),
    );
  }

  @override
  void dispose() {
    _controller.dispose();
    super.dispose();
  }
}