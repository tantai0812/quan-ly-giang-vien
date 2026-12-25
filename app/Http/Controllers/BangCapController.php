<?php
namespace App\Http\Controllers;
use App\Http\Requests\StoreBangCapRequest;
use App\Http\Requests\UpdateBangCapRequest;
use App\Models\BangCap;
class BangCapController extends Controller
{
    public function index()
    {
        $bangCaps = BangCap::withCount('giangViens')->orderBy('id')->get();
        return view('bangcap.index', compact('bangCaps'));
    }
    public function create()
    {
        return view('bangcap.create');
    }
    public function store(StoreBangCapRequest $request)
    {
        BangCap::create($request->validated());
        return redirect()->route('bangcap.index')->with('success', 'Thêm bằng cấp thành công!');
    }
    public function edit(BangCap $bangcap)
    {
        return view('bangcap.edit', ['bangCap' => $bangcap]);
    }
    public function update(UpdateBangCapRequest $request, BangCap $bangcap)
    {
        $bangcap->update($request->validated());
        return redirect()->route('bangcap.index')->with('success', 'Cập nhật bằng cấp thành công!');
    }
    public function destroy(BangCap $bangcap)
    {
        if ($bangcap->giangViens()->exists()) {
            return redirect()->route('bangcap.index')
                ->with('error', 'Không thể xóa bằng cấp "' . $bangcap->ten_bang_cap . '" vì đang có giảng viên sử dụng.');
        }
        $bangcap->delete();
        return redirect()->route('bangcap.index')->with('success', 'Đã xóa bằng cấp "' . $bangcap->ten_bang_cap . '".');
    }
}