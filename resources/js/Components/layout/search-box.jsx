import {Search} from "lucide-react";
import {Input} from "@/Components/ui/input.jsx";

export default function SearchBox({data, setData}){

    return (
        <div className="relative flex-1">
            <Search className="absolute left-2 top-2.5 h-4 w-4 text-muted-foreground"/>
            <Input placeholder="Pencarian"
                   value={data}
                   onChange={(e) => setData(e.target.value)}
                   className="pl-8"/>
        </div>
    )
}
