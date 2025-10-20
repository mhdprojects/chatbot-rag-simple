import SelectSearch from "@/Components/layout/select-search.jsx";
import {useEffect, useState} from "react";

export default function PackageProductItems({
            categories,
            defaultCategory = "",
            defaultProduct = "",
            defaultVariant = "",
            onRowHandleCategoryChange,
            onRowHandleProductChange,
            onRowHandleVariantChange,
            ...props
}){
    const [productList, setProductList] = useState([])
    const [variantList, setVariantList] = useState([])

    useEffect(() => {
        if (defaultCategory !== ""){

            fetch(route('product.select')+'?category='+defaultCategory)
                .then(response => response.json())
                .then((result) => {
                    setProductList(result)
                })
        }

        if (defaultProduct !== ""){

            fetch(route('product.variants')+'?id='+defaultProduct)
                .then(response => response.json())
                .then((result) => {
                    setVariantList(result)
                })
        }

    }, []);

    const onChangeCategories = (value) => {
        return fetch(route('product.select')+'?category='+value)
            .then(response => response.json())
            .then((result) => {
                setProductList(result)
            })
    }

    const onChangeProduct = (value) => {
        return fetch(route('product.variants')+'?id='+value)
            .then(response => response.json())
            .then((result) => {
                setVariantList(result)
            })
    }

    return (
        <div className="grid grid-cols-3 gap-2" {...props}>
            <div className="w-full">
                <SelectSearch defaultValue={defaultCategory}
                              placeHolder="Pilih Category"
                              onChangeSelect={(selected) => {
                                  onChangeCategories(selected).then(r => {})
                                  onRowHandleCategoryChange(selected)
                              }}
                              items={categories} />
            </div>
            <div>
                <SelectSearch defaultValue={defaultProduct}
                              placeHolder="Pilih Product"
                              onChangeSelect={(selected) => {
                                  onChangeProduct(selected).then(r => {})
                                  onRowHandleProductChange(selected)
                              }}
                              items={productList} />
            </div>
            <div>
                <SelectSearch defaultValue={defaultVariant}
                              placeHolder="Pilih Variant"
                              onChangeSelect={(selected) => onRowHandleVariantChange(selected)}
                              items={variantList} />
            </div>
        </div>
    )
}
