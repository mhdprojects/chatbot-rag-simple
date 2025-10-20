import {Popover, PopoverContent, PopoverTrigger} from "@/Components/ui/popover.jsx";
import {Button} from "@/Components/ui/button.jsx";
import {Calendar} from "@/Components/ui/calendar.jsx";
import {CalendarIcon} from "lucide-react";
import {format} from "date-fns";
import {cn} from "@/lib/utils.js";

export default function DateRangePicker({period, setPeriod, className}){

    return (
        <div className={cn("grid gap-2", className)}>
            <Popover>
                <PopoverTrigger asChild>
                    <Button
                        id="date"
                        variant={"outline"}
                        className={cn(
                            "w-[300px] justify-start text-left font-normal",
                            !period && "text-muted-foreground"
                        )}
                    >
                        <CalendarIcon />
                        {period?.from ? (
                            period.to ? (
                                <>
                                    {format(period.from, "dd LLL y")} -{" "}
                                    {format(period.to, "dd LLL y")}
                                </>
                            ) : (
                                format(period.from, "dd LLL y")
                            )
                        ) : (
                            <span>Pilih Tanggal</span>
                        )}
                    </Button>
                </PopoverTrigger>
                <PopoverContent className="w-auto p-0" align="start">
                    <Calendar
                        initialFocus
                        mode="range"
                        defaultMonth={period?.from}
                        selected={period}
                        onSelect={setPeriod}
                        numberOfMonths={2}
                    />
                </PopoverContent>
            </Popover>
        </div>
    )
}
