
import {NumericFormat} from "react-number-format";

export function CurrencyDisabled({value, isRightSide = false, ...props}){

    return (
        <NumericFormat
            value={value}
            className={`flex h-9 w-full rounded-md border border-input bg-slate-50 items-center px-3 py-1 text-base shadow-sm transition-colors file:border-0 file:bg-transparent file:text-sm file:font-medium file:text-foreground placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring disabled:cursor-not-allowed disabled:opacity-50 md:text-sm ${isRightSide && 'justify-end'}`}
            thousandSeparator=","
            displayType="text"
            {...props}
        />
    )
}
