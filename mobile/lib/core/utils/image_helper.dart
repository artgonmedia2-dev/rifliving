import 'dart:io';
import 'package:flutter_image_compress/flutter_image_compress.dart';
import 'package:path_provider/path_provider.dart';
import 'package:path/path.dart' as p;

class ImageHelper {
  static Future<File> compressImage(File file) async {
    final tempDir = await getTemporaryDirectory();
    final fileName = p.basenameWithoutExtension(file.path);
    final targetPath = p.join(tempDir.path, '${fileName}_compressed.jpg');

    final result = await FlutterImageCompress.compressAndGetFile(
      file.absolute.path,
      targetPath,
      quality: 70, // Compresser à 70% pour un bon compromis taille/qualité
      format: CompressFormat.jpeg,
    );

    if (result == null) return file;

    return File(result.path);
  }
}
