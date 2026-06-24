import { useEffect, useMemo, useState } from "react";
import { __ } from "@wordpress/i18n";
import { withSelect } from "@wordpress/data";
import { Disabled, Spinner } from "@wordpress/components";
import apiFetch from "@wordpress/api-fetch";

// import { tabController } from '../../../../../../Components/utils/functions';
import { tabController } from "../../../../bpl-tools/utils/functions";

import Settings from "./Settings/Settings";
import ClipBoard from "./Settings/ClipBoard";

/**
 * Remove empty / default-ish values to reduce payload size.
 * Optional but recommended to avoid huge POST payloads.
 */
const pruneEmpty = (value) => {
  if (value === null || value === undefined) return undefined;

  // Keep booleans/numbers
  if (typeof value === "boolean" || typeof value === "number") return value;

  // Remove empty strings
  if (typeof value === "string") return value.trim() === "" ? undefined : value;

  // Arrays
  if (Array.isArray(value)) {
    const arr = value
      .map(pruneEmpty)
      .filter((v) => v !== undefined && v !== null);
    return arr.length ? arr : undefined;
  }

  // Objects
  if (typeof value === "object") {
    const out = {};
    Object.keys(value).forEach((k) => {
      const v = pruneEmpty(value[k]);
      if (v !== undefined) out[k] = v;
    });
    return Object.keys(out).length ? out : undefined;
  }

  return value;
};

const PostServerSideRender = ({
  block,
  attributes,
  LoadingResponsePlaceholder,
}) => {
  const [rendered, setRendered] = useState("");
  const [isLoading, setIsLoading] = useState(true);
  const [errorMsg, setErrorMsg] = useState("");

  const cleanAttributes = useMemo(() => {
    const pruned = pruneEmpty(attributes);
    return pruned && typeof pruned === "object" ? pruned : attributes;
  }, [attributes]);

  useEffect(() => {
    let alive = true;

    setIsLoading(true);
    setErrorMsg("");

    apiFetch({
      path: `/wp/v2/block-renderer/${block}?context=edit`,
      method: "POST",
      data: { attributes: cleanAttributes },
    })
      .then((res) => {
        if (!alive) return;
        setRendered(res?.rendered ?? "");
        setIsLoading(false);
      })
      .catch((err) => {
        if (!alive) return;

        setRendered("");
        setIsLoading(false);

        const msg =
          err?.message ||
          __(
            "Error loading block preview. Please check console/server logs.",
            "popular-products",
          );

        setErrorMsg(msg);
      });

    return () => {
      alive = false;
    };
  }, [block, cleanAttributes]);

  const Placeholder = LoadingResponsePlaceholder;

  return (
    <Placeholder showLoader={isLoading}>
      {errorMsg ? (
        <div className="wppError">
          <strong>{__("Error:", "popular-products")}</strong> {errorMsg}
        </div>
      ) : (
        <div dangerouslySetInnerHTML={{ __html: rendered }} />
      )}
    </Placeholder>
  );
};

const Edit = (props) => {
  const {
    name,
    attributes,
    setAttributes,
    clientId,
    isSelected,
    allCategories,
    CPTType,
    currentPostId,
  } = props;


  const shortcode = `[wppb id=${currentPostId}]`;

  useEffect(() => {
    if (!clientId) return;
    const next = clientId.substring(0, 10);
    // avoid unnecessary updates
    if (attributes?.cId !== next) setAttributes({ cId: next });
  }, [clientId]);

  useEffect(() => tabController(), [isSelected]);

  return (
    <>
      <Settings
        attributes={attributes}
        setAttributes={setAttributes}
        allCategories={allCategories}
       
      />
      {CPTType === "wppb" && <ClipBoard shortCode={shortcode} />}

      <Disabled>
        <PostServerSideRender
          block={name}
          attributes={attributes}
          LoadingResponsePlaceholder={Loading}
        />
      </Disabled>
    </>
  );
};

export default withSelect((select) => {
  const editor = select("core/editor");
  const CPTType = editor.getCurrentPostType?.();
  const currentPostId = editor.getCurrentPostId?.();
  return {
    allCategories: select("core").getEntityRecords("taxonomy", "product_cat", {
      per_page: -1,
    }),
    CPTType,
    currentPostId,
  };
})(Edit);

const Loading = ({ children, showLoader }) => (
  <div className={`wppLoader ${showLoader ? "showLoader" : ""}`}>
    {showLoader && (
      <h3 className="wppLoading">
        <Spinner /> {__("Loading...", "popular-products")}
      </h3>
    )}

    {children}
  </div>
);
