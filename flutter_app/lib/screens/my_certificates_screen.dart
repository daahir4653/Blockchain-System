import 'package:flutter/material.dart';
import 'package:shared_preferences/shared_preferences.dart';
import 'dart:convert';

class MyCertificatesScreen extends StatefulWidget {
  const MyCertificatesScreen({super.key});

  @override
  // FIXED: Return type changed from _MyCertificatesScreenState to State<MyCertificatesScreen>
  // to satisfy the library_private_types_in_public_api lint.
  State<MyCertificatesScreen> createState() => _MyCertificatesScreenState();
}

class _MyCertificatesScreenState extends State<MyCertificatesScreen> {
  List<Map<String, dynamic>> _savedCertificates = [];
  bool _isLoading = true;

  @override
  void initState() {
    super.initState();
    _loadSavedCertificates();
  }

  Future<void> _loadSavedCertificates() async {
    if (!mounted) return;
    setState(() => _isLoading = true);
    
    try {
      final prefs = await SharedPreferences.getInstance();
      final String? certsJson = prefs.getString('saved_certificates');
      
      if (certsJson != null) {
        final List<dynamic> decoded = json.decode(certsJson);
        if (mounted) {
          setState(() {
            _savedCertificates = List<Map<String, dynamic>>.from(decoded);
          });
        }
      }
    } catch (e) {
      debugPrint("Error loading certificates: $e");
    } finally {
      if (mounted) {
        setState(() => _isLoading = false);
      }
    }
  }

  Future<void> _deleteCertificate(int index) async {
    if (index < 0 || index >= _savedCertificates.length) return;

    final removedCert = _savedCertificates[index];
    setState(() {
      _savedCertificates.removeAt(index);
    });

    try {
      final prefs = await SharedPreferences.getInstance();
      final certificatesJson = json.encode(_savedCertificates);
      await prefs.setString('saved_certificates', certificatesJson);

      if (!mounted) return;
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(
          content: Text('Certificate deleted'),
          behavior: SnackBarBehavior.floating,
          backgroundColor: Colors.green,
        ),
      );
    } catch (e) {
      if (mounted) {
        setState(() {
          _savedCertificates.insert(index, removedCert);
        });
      }
      
      if (!mounted) return;
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(
          content: Text('Error saving changes'),
          backgroundColor: Colors.red,
        ),
      );
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: Colors.grey[50], // Matching HomeScreen background
      appBar: AppBar(
        title: const Text('My Certificates'),
        backgroundColor: const Color(0xFF001f3f),
        foregroundColor: Colors.white,
        elevation: 0,
      ),
      body: _isLoading
          ? const Center(child: CircularProgressIndicator())
          : RefreshIndicator(
              onRefresh: _loadSavedCertificates,
              child: _savedCertificates.isEmpty
                  ? _buildEmptyState()
                  : ListView.builder(
                      padding: const EdgeInsets.symmetric(vertical: 12),
                      itemCount: _savedCertificates.length,
                      itemBuilder: (context, index) {
                        final certificate = _savedCertificates[index];
                        return _buildCertificateCard(certificate, index);
                      },
                    ),
            ),
    );
  }

  Widget _buildEmptyState() {
    return Center(
      child: Column(
        mainAxisAlignment: MainAxisAlignment.center,
        children: [
          Icon(Icons.folder_open, size: 80, color: Colors.grey[300]),
          const SizedBox(height: 16),
          const Text(
            'No saved certificates',
            style: TextStyle(fontSize: 18, color: Colors.grey),
          ),
        ],
      ),
    );
  }

  Widget _buildCertificateCard(Map<String, dynamic> certificate, int index) {
    return Card(
      elevation: 1,
      margin: const EdgeInsets.symmetric(horizontal: 16, vertical: 6),
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
      child: ListTile(
        contentPadding: const EdgeInsets.all(12),
        leading: CircleAvatar(
          backgroundColor: const Color(0xFF001f3f).withValues(alpha: 0.1),
          child: const Icon(Icons.description, color: Color(0xFF001f3f)),
        ),
        title: Text(
          certificate['student_name'] ?? 'Unknown Student',
          style: const TextStyle(fontWeight: FontWeight.bold),
        ),
        subtitle: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Text(certificate['degree'] ?? 'Certificate'),
            const SizedBox(height: 4),
            Text(
              'Issued by: ${certificate['university_name'] ?? 'N/A'}',
              style: const TextStyle(fontSize: 12),
            ),
          ],
        ),
        trailing: IconButton(
          icon: const Icon(Icons.delete_outline, color: Colors.redAccent),
          onPressed: () => _deleteCertificate(index),
        ),
      ),
    );
  }
}