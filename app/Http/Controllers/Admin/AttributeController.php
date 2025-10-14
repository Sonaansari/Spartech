<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attribute;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AttributeController extends Controller
{
    // list page
    public function index()
    {
        $attributes = Attribute::orderBy('id')->get();
        return view('admin.attributes.index', compact('attributes'));
    }

    // create attribute
    public function store(Request $request)
    {
        $request->validate(['name' => 'required|string|max:255']);

        $attribute = Attribute::create([
            'name' => $request->name,
            'values' => [], // start empty
        ]);

        return response()->json(['status' => 'success', 'message' => 'Attribute created', 'data' => $attribute]);
    }

    // update attribute name
    public function update(Request $request, Attribute $attribute)
    {
        $request->validate(['name' => 'required|string|max:255']);
        $attribute->update(['name' => $request->name]);

        return response()->json(['status' => 'success', 'message' => 'Attribute updated', 'data' => $attribute]);
    }

    // delete attribute
    public function destroy(Attribute $attribute)
    {
        $attribute->delete();
        return response()->json(['status' => 'success', 'message' => 'Attribute deleted']);
    }

    // add a value to attribute (values are array of objects {id, value})
    public function addValue(Request $request, Attribute $attribute)
    {
        $request->validate(['value' => 'required|string|max:255']);

        $values = $attribute->values ?? [];
        $new = [
            'id'    => (string) Str::uuid(),
            'value' => $request->value,
        ];
        $values[] = $new;
        $attribute->values = $values;
        $attribute->save();

        return response()->json(['status' => 'success', 'message' => 'Value added', 'value' => $new, 'values' => $attribute->values]);
    }

    // update single value by valueId
    public function updateValue(Request $request, Attribute $attribute, $valueId)
    {
        $request->validate(['value' => 'required|string|max:255']);
        $values = $attribute->values ?? [];
        $found = false;

        foreach ($values as &$v) {
            if (isset($v['id']) && $v['id'] === $valueId) {
                $v['value'] = $request->value;
                $found = true;
                break;
            }
        }

        if (! $found) {
            return response()->json(['status' => 'error', 'message' => 'Value not found'], 404);
        }

        $attribute->values = $values;
        $attribute->save();

        return response()->json(['status' => 'success', 'message' => 'Value updated', 'values' => $attribute->values]);
    }

    // delete single value by valueId
    public function deleteValue(Attribute $attribute, $valueId)
    {
        $values = collect($attribute->values ?? []);
        $filtered = $values->reject(function ($v) use ($valueId) {
            return isset($v['id']) && $v['id'] === $valueId;
        })->values()->all();

        $attribute->values = $filtered;
        $attribute->save();

        return response()->json(['status' => 'success', 'message' => 'Value deleted', 'values' => $attribute->values]);
    }
}
