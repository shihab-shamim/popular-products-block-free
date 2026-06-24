		export const addArrItem = (arr, item) => {
			const index = arr.indexOf(item);
			if (index === -1) {
				arr.push(item);
			}
			return arr;
		}
		export const removeArrItem = (arr, item) => {
			const index = arr.indexOf(item);
			if (index > -1) {
				arr.splice(index, 1);
			}
			return arr;
		}
		export const filterSelected = (taxonomy, selected) => taxonomy?.map(tax => tax.slug)?.filter(tax => selected.indexOf(tax) !== -1);
