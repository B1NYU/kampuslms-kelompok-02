<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMaterialRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'course_id'    => ['required', 'integer', 'exists:courses,id'],
            'session'      => ['nullable', 'integer', 'between:1,16'],
            'title'        => ['required', 'string', 'max:255'],
            'description'  => ['nullable', 'string', 'max:2000'],
            'type'         => ['required', 'in:file,link'],
            'file'         => [
                'required_if:type,file',
                'nullable',
                'file',
                'mimes:pdf,ppt,pptx,docx',
                'mimetypes:application/pdf,application/vnd.ms-powerpoint,application/vnd.openxmlformats-officedocument.presentationml.presentation,application/vnd.openxmlformats-officedocument.wordprocessingml.document,application/zip',
                'max:20480'
            ],
            'external_url' => ['required_if:type,link', 'nullable', 'url:http,https', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required'           => 'Judul materi wajib diisi.',
            'file.required_if'         => 'Pilih berkas PDF, PPT, PPTX, atau DOCX yang akan diunggah.',
            'file.mimes'               => 'Berkas harus berformat PDF, PPT, PPTX, atau DOCX.',
            'file.mimetypes'           => 'Format berkas tidak dikenali. Harap unggah berkas PDF, PPT, PPTX, atau DOCX.',
            'file.max'                 => 'Ukuran berkas maksimal 20 MB.',
            'file.uploaded'            => 'Berkas gagal diunggah. Ukurannya mungkin melebihi batas server (upload_max_filesize).',
            'external_url.required_if' => 'URL tautan wajib diisi.',
            'external_url.url'         => 'URL harus diawali http:// atau https://.',
        ];
    }
}