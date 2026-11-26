<?php

namespace App\Http\Requests;

use App\Enums\CarStatus;
use App\Models\Car;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCarRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'brand' => ['required', 'string', 'max:80'],
            'model' => ['required', 'string', 'max:80'],
            'year' => ['required', 'integer', 'min:1990', 'max:'.(now()->year + 1)],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'description' => ['required', 'string', 'max:5000'],
            'price_per_day' => ['required', 'numeric', 'min:1', 'max:100000'],
            'transmission' => ['required', Rule::in(array_keys(Car::TRANSMISSIONS))],
            'fuel_type' => ['required', Rule::in(array_keys(Car::FUEL_TYPES))],
            'seats' => ['required', 'integer', 'min:1', 'max:9'],
            'doors' => ['required', 'integer', 'min:1', 'max:6'],
            'registration_number' => ['required', 'string', 'max:30', 'unique:cars,registration_number'],
            'status' => ['required', Rule::enum(CarStatus::class)],
            'main_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'images' => ['nullable', 'array', 'max:6'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'registration_number.unique' => 'Ce numéro d\'immatriculation est déjà enregistré.',
            'main_image.image' => 'Le fichier principal doit être une image.',
            'images.*.image' => 'Chaque fichier de la galerie doit être une image.',
            'images.*.max' => 'Chaque image doit peser moins de 4 Mo.',
        ];
    }
}
