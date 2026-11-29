<?php

namespace App\Http\Requests;

use App\Models\Pv;

class UpdatePvRequest extends StorePvRequest
{
    public function authorize(): bool
    {
        $pv = $this->route('pv');

        return $pv instanceof Pv && $this->user() !== null && $this->user()->can('update', $pv);
    }

    public function rules(): array
    {
        $regles = parent::rules();
        $regles['fichier'] = ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:20480'];

        return $regles;
    }

    protected function pvIgnore(): ?int
    {
        $pv = $this->route('pv');

        if ($pv instanceof Pv) {
            return $pv->id;
        }

        return is_numeric($pv) ? (int) $pv : null;
    }
}
