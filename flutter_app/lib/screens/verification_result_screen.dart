import 'dart:convert';
import 'package:flutter/material.dart';
import 'package:http/http.dart' as http;
import 'package:shared_preferences/shared_preferences.dart';
import 'package:intl/intl.dart';

class VerificationResultScreen extends StatefulWidget {
  const VerificationResultScreen({super.key});

  @override
  State<VerificationResultScreen> createState() => _VerificationResultScreenState();
}

class _VerificationResultScreenState extends State<VerificationResultScreen> {
  bool _isLoading = true;
  bool _isVerified = false;
  Map<String, dynamic>? _certificateData;
  Map<String, dynamic>? _blockchainData;
  String? _errorMessage;

  @override
  void didChangeDependencies() {
    super.didChangeDependencies();
    // Waxaan ku darnay hubin si uusan barnaamijku u istaagin haddii xogta la waayo
    if (_isLoading) {
      _verifyCertificate();
    }
  }

  Future<void> _verifyCertificate() async {
    // 1. HUBINTA XOGTA (Arguments Safety)
    final settings = ModalRoute.of(context)?.settings;
    if (settings == null || settings.arguments == null) {
      if (mounted) {
        setState(() {
          _errorMessage = "Ma jiro QR Code la iskaan gareeyey.";
          _isLoading = false;
        });
      }
      return;
    }

    final args = settings.arguments as Map<String, dynamic>;
    final String? hash = args['hash'];

    if (hash == null || hash.isEmpty) {
      if (mounted) {
        setState(() {
          _errorMessage = "Hash-ka shahaadada lama helin.";
          _isLoading = false;
        });
      }
      return;
    }

    // 2. URL-KA SERVER-KA (XAMPP)
    // Haddii aad isticmaalayso Android Emulator, localhost waa 10.0.2.2
    final String verifyUrl = args['verify_url'] ?? 'http://10.0.2.2/Blockchain/api/verify.php';

    try {
      final response = await http.get(
        Uri.parse('$verifyUrl?hash=$hash'),
        headers: {'Content-Type': 'application/json'},
      );

      if (!mounted) return;

      if (response.statusCode == 200) {
        final data = json.decode(response.body);
        
        if (data['success'] == true && data['verified'] == true) {
          setState(() {
            _isVerified = true;
            _certificateData = data['certificate'];
            _blockchainData = data['blockchain'];
            _isLoading = false;
          });
        } else {
          setState(() {
            _isVerified = false;
            _errorMessage = data['message'] ?? 'Shahaadadaan laguma helin diiwaanka.';
            _isLoading = false;
          });
        }
      } else {
        setState(() {
          _isVerified = false;
          _errorMessage = 'Server-ka lama xiriiri karo: ${response.statusCode}';
          _isLoading = false;
        });
      }
    } catch (e) {
      if (!mounted) return;
      setState(() {
        _isVerified = false;
        _errorMessage = 'Cilad dhanka internet-ka ah: Hubi XAMPP-kaaga.';
        _isLoading = false;
      });
    }
  }

  // KEYDINTA SHAHAADADA (Shared Preferences)
  Future<void> _saveCertificate() async {
    if (_certificateData == null) return;

    try {
      final prefs = await SharedPreferences.getInstance();
      final List<String> savedList = prefs.getStringList('saved_certificates') ?? [];
      
      final String certificateJson = json.encode(_certificateData);
      
      if (!savedList.contains(certificateJson)) {
        savedList.add(certificateJson);
        await prefs.setStringList('saved_certificates', savedList);
        
        if (!mounted) return;
        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(content: Text('Shahaadada waa la keydiyey!'), backgroundColor: Colors.green),
        );
      } else {
        if (!mounted) return;
        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(content: Text('Horey ayay u keydsanayd.'), backgroundColor: Colors.orange),
        );
      }
    } catch (e) {
      if (!mounted) return;
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(content: Text('Error: ${e.toString()}'), backgroundColor: Colors.red),
      );
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: Colors.white,
      appBar: AppBar(
        title: const Text('Natiijada Hubinta'),
        backgroundColor: const Color(0xFF001f3f),
        foregroundColor: Colors.white,
      ),
      body: _isLoading
          ? const Center(
              child: Column(
                mainAxisAlignment: MainAxisAlignment.center,
                children: [
                  CircularProgressIndicator(color: Color(0xFF001f3f)),
                  SizedBox(height: 16),
                  Text('Baaritaan ayaa socda...'),
                ],
              ),
            )
          : _buildResult(),
    );
  }

  Widget _buildResult() {
    return SingleChildScrollView(
      padding: const EdgeInsets.all(16),
      child: Column(
        children: [
          _buildStatusCard(),
          const SizedBox(height: 20),
          if (_isVerified && _certificateData != null) ...[
            _buildCertificateDetails(),
            const SizedBox(height: 16),
            if (_blockchainData != null) _buildBlockchainDetails(),
            const SizedBox(height: 24),
            _buildActionButtons(),
          ] else ...[
            _buildErrorCard(),
          ],
        ],
      ),
    );
  }

  Widget _buildStatusCard() {
    final color = _isVerified ? Colors.green : Colors.red;
    return Container(
      padding: const EdgeInsets.all(20),
      decoration: BoxDecoration(
        color: color.withValues(alpha: 0.1),
        borderRadius: BorderRadius.circular(15),
        border: Border.all(color: color.withValues(alpha: 0.5)),
      ),
      child: Row(
        children: [
          Icon(_isVerified ? Icons.check_circle : Icons.cancel, size: 50, color: color),
          const SizedBox(width: 15),
          Expanded(
            child: Text(
              _isVerified ? 'Shahaadadu waa Sax' : 'Waa la diiday',
              style: TextStyle(fontSize: 22, fontWeight: FontWeight.bold, color: color),
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildCertificateDetails() {
    return Card(
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
      child: Padding(
        padding: const EdgeInsets.all(16),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            const Text('Macluumaadka Shahaadada', style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold)),
            const Divider(),
            _buildDetailRow('Magaca', _certificateData?['student_name'] ?? '---'),
            _buildDetailRow('Shahaadada', _certificateData?['degree'] ?? '---'),
            _buildDetailRow('Taariikhda', _formatDate(_certificateData?['graduation_date'] ?? '')),
          ],
        ),
      ),
    );
  }

  Widget _buildBlockchainDetails() {
    return Card(
      color: Colors.blueGrey[50],
      child: Padding(
        padding: const EdgeInsets.all(16),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            const Row(
              children: [
                Icon(Icons.link, size: 20),
                SizedBox(width: 8),
                Text('Blockchain Proof', style: TextStyle(fontWeight: FontWeight.bold)),
              ],
            ),
            const Divider(),
            _buildDetailRow('Block #', _blockchainData?['block_number']?.toString() ?? '---'),
            _buildDetailRow('Hash', _certificateData?['hash'] ?? '---'),
          ],
        ),
      ),
    );
  }

  Widget _buildActionButtons() {
    return Column(
      children: [
        SizedBox(
          width: double.infinity,
          height: 50,
          child: ElevatedButton.icon(
            onPressed: _saveCertificate,
            icon: const Icon(Icons.save),
            label: const Text('Keydi Shahaadada'),
            style: ElevatedButton.styleFrom(backgroundColor: const Color(0xFF001f3f), foregroundColor: Colors.white),
          ),
        ),
        TextButton(
          onPressed: () => Navigator.pop(context),
          child: const Text('Dib u noqo'),
        ),
      ],
    );
  }

  Widget _buildErrorCard() {
    return Column(
      children: [
        const Icon(Icons.warning_amber_rounded, size: 80, color: Colors.orange),
        const SizedBox(height: 16),
        Text(_errorMessage ?? 'Cilad aan la garanayn ayaa dhacday.', textAlign: TextAlign.center),
        const SizedBox(height: 20),
        ElevatedButton(onPressed: () => Navigator.pop(context), child: const Text('Isku day mar kale')),
      ],
    );
  }

  Widget _buildDetailRow(String label, String value) {
    return Padding(
      padding: const EdgeInsets.symmetric(vertical: 6),
      child: Row(
        children: [
          Text('$label: ', style: const TextStyle(fontWeight: FontWeight.bold, color: Colors.grey)),
          Expanded(child: Text(value, style: const TextStyle(color: Color(0xFF001f3f)))),
        ],
      ),
    );
  }

  String _formatDate(String dateString) {
    try {
      final date = DateTime.parse(dateString);
      return DateFormat('dd/MM/yyyy').format(date);
    } catch (e) { return dateString; }
  }
}