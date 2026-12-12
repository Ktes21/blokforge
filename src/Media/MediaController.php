<?php

namespace BlokForge\Blocks\Media;

use BlokForge\Blocks\Registry\BlockRegistry;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

/**
 * Editor upload endpoint. The editor passes the block type and the field
 * name, the uploader validates against the media config and the field's
 * photo slot, and returns the stored path for the form value.
 */
class MediaController extends Controller
{
    public function __construct(
        private MediaUploader $uploader,
        private BlockRegistry $registry,
    ) {}

    public function store(Request $request)
    {
        $request->validate(['file' => ['required', 'file']]);

        $slot = null;
        $type = (string) $request->input('block_type', '');
        $field = (string) $request->input('field', '');
        if ($type && $field && $this->registry->has($type)) {
            $slot = $this->registry->get($type)->photoSlots()[$field] ?? null;
        }

        $result = $this->uploader->store($request->file('file'), $slot);

        return response()->json($result);
    }
}
