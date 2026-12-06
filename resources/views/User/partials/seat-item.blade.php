@php 
    $isOccupied = in_array($seat, $occupiedSeats); 
@endphp

<label class="relative group">
    <input type="checkbox" name="selected_seats[]" value="{{ $seat }}"
           data-multiplier="{{ $multiplier }}" data-class="{{ $class }}"
           class="hidden peer seat-checkbox" {{ $isOccupied ? 'disabled' : '' }}>
    
    <div class="w-10 h-11 rounded-xl flex flex-col items-center justify-center text-[11px] font-bold transition-all border
        {{ $isOccupied 
            ? 'bg-rose-50 text-rose-500 border-rose-200 cursor-not-allowed opacity-75' 
            : 'bg-[#F8F6F2] text-[#181216] border-[#E2DDD5] hover:border-[#C59B27] hover:bg-white peer-checked:bg-[#2D0A1E] peer-checked:text-[#D4AF37] peer-checked:border-[#D4AF37] peer-checked:scale-105 peer-checked:shadow-md cursor-pointer' 
        }}">
        
        @if($isOccupied)
            <span class="text-xs font-bold text-rose-500"><i class="bi bi-x-lg"></i></span>
        @else
            <span>{{ substr($seat, -1) }}</span>
        @endif
    </div>
</label>