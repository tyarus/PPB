import 'package:flutter/material.dart';

class FormMatkulPage extends StatefulWidget {
  const FormMatkulPage({super.key});

  @override
  State<FormMatkulPage> createState() => _FormMatkulPageState();
}

class _FormMatkulPageState extends State<FormMatkulPage> {
  final _formKey = GlobalKey<FormState>();
  final _kodeMatkulController = TextEditingController();
  String? _selectedMatkul;
  String? _selectedSks;

  final Map<String, String> _matkulOptions = {
    'Metopen': 'si001',
    'PBB': 'si002', 
    'SERP': 'si003',
    'RO': 'si004',
  };

  final List<String> _sksOptions = ['1', '2', '3', '4'];

  @override
  void dispose() {
    _kodeMatkulController.dispose();
    super.dispose();
  }

  void _onMatkulChanged(String? value) {
    setState(() {
      _selectedMatkul = value;
      _kodeMatkulController.text = _matkulOptions[value] ?? '';
    });
  }

  void _submitForm() {
    if (_formKey.currentState!.validate()) {
      // Tampilkan output
      showDialog(
        context: context,
        builder: (BuildContext context) {
          return AlertDialog(
            title: const Text('Data Mata Kuliah'),
            content: Column(
              mainAxisSize: MainAxisSize.min,
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text('Kode Mata Kuliah: ${_kodeMatkulController.text}'),
                Text('Nama Mata Kuliah: ${_selectedMatkul ?? ''}'),
                Text('SKS: ${_selectedSks ?? ''}'),
              ],
            ),
            actions: [
              TextButton(
                onPressed: () => Navigator.of(context).pop(),
                child: const Text('OK'),
              ),
            ],
          );
        },
      );
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Form Mata Kuliah'),
        backgroundColor: Theme.of(context).colorScheme.inversePrimary,
      ),
      body: Padding(
        padding: const EdgeInsets.all(16.0),
        child: Form(
          key: _formKey,
          child: Column(
            children: [
              TextFormField(
                controller: _kodeMatkulController,
                decoration: const InputDecoration(
                  labelText: 'Kode Mata Kuliah',
                  border: OutlineInputBorder(),
                  prefixIcon: Icon(Icons.code),
                ),
                readOnly: true,
                validator: (value) {
                  if (value == null || value.isEmpty) {
                    return 'Pilih mata kuliah terlebih dahulu';
                  }
                  return null;
                },
              ),
              const SizedBox(height: 16),
              DropdownButtonFormField<String>(
                decoration: const InputDecoration(
                  labelText: 'Nama Mata Kuliah',
                  border: OutlineInputBorder(),
                  prefixIcon: Icon(Icons.book),
                ),
                value: _selectedMatkul,
                items: _matkulOptions.keys.map((String matkul) {
                  return DropdownMenuItem<String>(
                    value: matkul,
                    child: Text(matkul),
                  );
                }).toList(),
                onChanged: _onMatkulChanged,
                validator: (value) {
                  if (value == null || value.isEmpty) {
                    return 'Pilih mata kuliah';
                  }
                  return null;
                },
              ),
              const SizedBox(height: 16),
              DropdownButtonFormField<String>(
                decoration: const InputDecoration(
                  labelText: 'SKS Mata Kuliah',
                  border: OutlineInputBorder(),
                  prefixIcon: Icon(Icons.star),
                ),
                value: _selectedSks,
                items: _sksOptions.map((String sks) {
                  return DropdownMenuItem<String>(
                    value: sks,
                    child: Text('$sks SKS'),
                  );
                }).toList(),
                onChanged: (String? value) {
                  setState(() {
                    _selectedSks = value;
                  });
                },
                validator: (value) {
                  if (value == null || value.isEmpty) {
                    return 'Pilih SKS mata kuliah';
                  }
                  return null;
                },
              ),
              const SizedBox(height: 24),
              SizedBox(
                width: double.infinity,
                child: ElevatedButton(
                  onPressed: _submitForm,
                  style: ElevatedButton.styleFrom(
                    padding: const EdgeInsets.symmetric(vertical: 16),
                  ),
                  child: const Text('Submit'),
                ),
              ),
            ],
          ),
        ),
      ),
    );
  }
}