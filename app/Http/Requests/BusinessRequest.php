<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BusinessRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // sarebbe da fare meglio, magari con un policy, per ora autorizzo tutto
        // NB pero le rotte sono protette da auth middleware, quindi solo utenti autenticati possono accedere a queste rotte, e quindi a queste request
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {

        if( request()->isMethod('post')) {
            return [
                'business_name' => 'required|string|max:255',
                'contact_email' => 'nullable|email|unique:businesses,contact_email',
            ];

        } else if(request()->isMethod('put') || request()->isMethod('patch')) {
            return [
                'business_name' => 'required|string|max:255',
                'contact_email' => 'nullable|email|unique:businesses,contact_email,' . $this->route('business')->id,
            ];
        } else {
            
            return [
                //
                'business_name' => 'required|string|max:255',
                'contact_email' => 'nullable|email|',
            ];
        }
    }
}
