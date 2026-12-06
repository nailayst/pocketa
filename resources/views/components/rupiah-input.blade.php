@props(['value' => '', 'id' => null])

<div
    x-data="{
        amount: @js((string) $value),

        init() {
            this.amount = this.clean(this.amount);
        },

        clean(value) {
            return String(value ?? '')
                .replace(/[^0-9]/g, '')
                .replace(/^0+(?=\d)/, '')
                .slice(0, 13);
        },

        format(value) {
            return String(value)
                .replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        },

        updateAmount(event) {
            this.amount = this.clean(event.target.value);
            event.target.value = this.format(this.amount);
        }
    }"
    class="flex items-center rounded-2xl border border-slate-200 bg-slate-50 px-4"
>
    <span class="text-xl font-semibold text-slate-400">
        Rp
    </span>

    <input
        type="text"
        id="{{ $id }}"
        inputmode="numeric"
        autocomplete="off"
        aria-label="Amount"
        required
        pattern="[1-9][0-9]{0,2}(\.[0-9]{3}){0,4}"
        title="Enter an amount greater than zero"
        placeholder="0"
        :value="format(amount)"
        @input="updateAmount($event)"
        class="w-full border-0 bg-transparent py-4 text-3xl font-bold text-ink focus:ring-0"
    >

    <input
        type="hidden"
        name="amount"
        :value="amount"
    >
</div>