<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Hash;

class SignUpRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return true;
    }


    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        $user_id = $this->request->get("user_id");
        return [
            // Kullanıcı Bilgileri
            "name" => "required|sometimes|min:3",
            "email" => "required|sometimes|email|ends_with:.com|unique:App\Models\User,email,$user_id",
            'password' => 'required|sometimes|string|min:5',
            'phone' => 'required|string|max:20',

            // Adres Bilgileri
            'city'      => 'nullable|string|max:100',
            'district'  => 'nullable|string|max:100',
            'neighborhood' => 'nullable|string|max:150',
            'address'   => 'nullable|string',
            'zipcode'   => 'nullable|string|max:20',
        ];
    }

    public function messages(): array
    {
        return [
            "name.required" => "Bu alan zorunludur.",
            "name.min" => "Ad soyad alanı en az 3 karakterden oluşmalıdır.",
            "email.required" => "Bu alan zorunludur.",
            "email.email" => "Girdiğiniz değer e-posta formatına uygun olmalıdır.",
            "email.ends_with"  => "E-posta adresiniz .com ile bitmelidir.",
            "email.unique" => "Girdiğiniz e-posta sistemde kayıtlıdır.",
            "password.required" => "Bu alan zorunludur.",
            "password.min" => "Şifre alanı en az 5 karakterden oluşmalıdır.",
            "password.confirmed" => "Girilen şifreler aynı değildir.",
            'phone.required'     => 'Telefon numarası zorunludur.',
            'city.required'      => 'İl seçimi/girişi zorunludur.',
            'district.required'  => 'İlçe zorunludur.',
            'address.required'   => 'Açık adres zorunludur.',
        ];
    }

    protected function passedValidation()
    {
        if ($this->request->has("password")) {
            $password = $this->request->get("password");
            $this->request->set("password", Hash::make($password));
        }
    }
    

}