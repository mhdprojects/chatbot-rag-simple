import {Button} from "@/Components/ui/button";
import {Plus} from "lucide-react";
import {Link} from "@inertiajs/react";

export default function CreateButton({href}){

    return (
        <Link href={href}>
            <Button variant="default" type="button" className="cursor-pointer"><Plus/> Tambah</Button>
        </Link>
    )
}
