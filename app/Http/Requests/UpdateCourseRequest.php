<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCourseRequest extends FormRequest
{
    /**
     * Menentukan apakah pengguna boleh melakukan request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Aturan validasi saat memperbarui kursus.
     */
    public function rules(): array
    {
        $course = $this->route('course');

        return [
            'code' => [
                'required',
                'string',
                'max:20',
                Rule::unique('courses', 'code')->ignore($course?->id),
            ],

            'name' => [
                'required',
                'string',
                'min:3',
                'max:120',
            ],

            'description' => [
                'nullable',
                'string',
                'max:2000',
            ],

            // Validasi foto cover kursus
            'cover_image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],

            // Validasi video materi kursus
            'video_path' => [
                'nullable',
                'file',
                'mimes:mp4,mov,webm',
                'max:51200',
            ],

            'fee' => [
                'required',
                'integer',
                'min:0',
            ],

            'quota' => [
                'required',
                'integer',
                'between:1,500',
            ],

            'start_date' => [
                'required',
                'date',
            ],

            'status' => [
                'required',
                'in:draft,open,closed',
            ],
        ];
    }

    /**
     * Pesan kesalahan validasi dalam Bahasa Indonesia.
     */
    public function messages(): array
    {
        return [
            'code.required' => 'Kode kursus wajib diisi.',
            'code.unique' => 'Kode kursus sudah digunakan oleh kursus lain.',
            'code.max' => 'Kode kursus maksimal 20 karakter.',

            'name.required' => 'Nama kursus wajib diisi.',
            'name.min' => 'Nama kursus minimal 3 karakter.',
            'name.max' => 'Nama kursus maksimal 120 karakter.',

            'description.max' => 'Deskripsi maksimal 2000 karakter.',

            'cover_image.image' => 'File yang diunggah harus berupa gambar.',
            'cover_image.mimes' => 'Foto harus berformat JPG, JPEG, PNG, atau WEBP.',
            'cover_image.max' => 'Ukuran foto maksimal 2 MB.',

            'video_path.file' => 'Video materi harus berupa file.',
            'video_path.mimes' => 'Video harus berformat MP4, MOV, atau WEBM.',
            'video_path.max' => 'Ukuran video maksimal 50 MB.',

            'fee.required' => 'Biaya kursus wajib diisi.',
            'fee.integer' => 'Biaya kursus harus berupa angka.',
            'fee.min' => 'Biaya kursus tidak boleh kurang dari 0.',

            'quota.required' => 'Kuota kursus wajib diisi.',
            'quota.integer' => 'Kuota harus berupa angka.',
            'quota.between' => 'Kuota kursus harus antara 1 sampai 500.',

            'start_date.required' => 'Tanggal mulai wajib diisi.',
            'start_date.date' => 'Tanggal mulai tidak valid.',

            'status.required' => 'Status kursus wajib dipilih.',
            'status.in' => 'Status kursus tidak valid.',
        ];
    }
}