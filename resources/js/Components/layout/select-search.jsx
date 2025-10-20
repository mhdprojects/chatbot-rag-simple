import {Popover, PopoverContent, PopoverTrigger} from "@/Components/ui/popover.jsx";
import {Button} from "@/Components/ui/button.jsx";
import {Check, ChevronsUpDown} from "lucide-react";
import {Command, CommandEmpty, CommandGroup, CommandInput, CommandItem, CommandList} from "@/Components/ui/command.jsx";
import {cn} from "@/lib/utils.js";
import {useState} from "react";

export default function SelectSearch({items, defaultValue = "", placeHolder = "Select....", onChangeSelect}){
    const [open, setOpen] = useState(false)

    return (
        <Popover open={open} onOpenChange={setOpen}>
            <PopoverTrigger asChild>
                <Button
                    variant="outline"
                    role="combobox"
                    aria-expanded={open}
                    className="w-full justify-between">
                    {defaultValue
                        ? items.find((item) => item.id === defaultValue)?.name
                        : placeHolder}
                    <ChevronsUpDown className="ml-2 h-4 w-4 shrink-0 opacity-50" />
                </Button>
            </PopoverTrigger>
            <PopoverContent className="w-full p-0">
                <Command>
                    <CommandInput placeholder="Pencarian..." />
                    <CommandList>
                        <CommandEmpty>No items found.</CommandEmpty>
                        <CommandGroup>
                            {items.map((item, index) => (
                                <CommandItem
                                    key={index}
                                    value={item.id}
                                    onSelect={() => {
                                        onChangeSelect(item.id === defaultValue ? "" : item.id)
                                        setOpen(false)
                                    }}>

                                    <Check
                                        className={cn(
                                            "mr-2 h-4 w-4",
                                            defaultValue === item.id ? "opacity-100" : "opacity-0"
                                        )}/>
                                    {item.name}
                                </CommandItem>
                            ))}
                        </CommandGroup>
                    </CommandList>
                </Command>
            </PopoverContent>
        </Popover>
    )
}
