import {NumericFormat} from "react-number-format";

export default function CurrencyText({value, className = ''}){

    return (
        <NumericFormat
            value={value}
            className={className}
            displayType="text"
            thousandSeparator=","
        />
    )
}
