import {Popover, PopoverContent, PopoverTrigger} from "@/Components/ui/popover.jsx";
import {Button} from "@/Components/ui/button.jsx";
import {Calendar} from "@/Components/ui/calendar.jsx";
import {cn} from "@/lib/utils.js";
import {CalendarIcon} from "lucide-react";
import {format} from "date-fns";

export default function DatePicker({date, onChangeDate, className = ""}){

    return (
        <Popover>
            <PopoverTrigger asChild>
                <Button
                    variant={"outline"}
                    className={cn(
                        "w-full justify-start text-left font-normal",
                        !date && "text-muted-foreground", className
                    )}>
                    <CalendarIcon />
                    {date ? format(date, "dd-MM-yyyy") : <span>Pick a date</span>}
                </Button>
            </PopoverTrigger>
            <PopoverContent className="w-auto p-0" align="start">
                <Calendar
                    mode="single"
                    selected={date}
                    onSelect={onChangeDate}
                    initialFocus
                />
            </PopoverContent>
        </Popover>
    )
}
